<?php


namespace frontend\models\form;

use common\models\City;
use common\models\RBAC;
use common\models\voucher\VoucherLogo;
use common\services\telegram\TelegramNotificationService;
use Exception;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

class SignupUserForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $password_repeat;
    public $full_name;
    public $first_name;
    public $last_name;
    public $middle_name;
    public $date_of_birth;
    public $gender;
    public $phone;
    public $city_id;
    private $htmlTemplate;
    private $textTemplate;
    private $subjectMessage;
    private $emailAttribute;

    public $fullPhoneNumber;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    public $img;

    public $whats_app;
    public $telegram;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required', 'message' => 'E-Mail'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Этот email уже зарегистрирован.'],

            ['password', 'required', 'message' => 'Пароль'],
            ['password', 'string', 'min' => 6],

            ['phone', 'required', 'message' => 'Телефон'],
            [['full_name', 'phone', 'first_name', 'last_name', 'middle_name'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
            [['gender'], 'in', 'range' => [UserDetail::GENDER_FEMALE, UserDetail::GENDER_MALE]],

            [['date_of_birth'], 'date', 'format' => 'php:Y-m-d'],

            [['img'], 'string', 'max' => 255],

            ['fullPhoneNumber', 'unique',
                'targetClass' => UserDetail::class,
                'targetAttribute' => 'phone',
                'message' => Yii::t('app', 'Этот номер телефона уже был использован.'),
            ],

            [['telegram'], 'required',
                'when' => function ($model) {
                    return empty($model->whats_app);
                },
                'message' => 'Заполните хотя бы одно поле: Telegram или WhatsApp.',
                'whenClient' => "function (attribute, value) {                 
                    var whatsAppVal = $('#signupuserform-whats_app').val();
                    return !whatsAppVal; 
                }"
            ],

            [['whats_app'], 'required',
                'when' => function ($model) {
                    return empty($model->telegram);
                },
                'message' => 'Заполните хотя бы одно поле: Telegram или WhatsApp.',
                'whenClient' => "function (attribute, value) {
                    var telegramVal = $('#signupuserform-telegram').val();
                    return !telegramVal;
                }"
            ],
        ];
    }

    public function afterValidate()
    {
        parent::afterValidate();

        if ($this->hasErrors('fullPhoneNumber')) {
            $this->addError('phone', $this->getFirstError('fullPhoneNumber'));
            $this->clearErrors('fullPhoneNumber');
        }
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Логин',
            'password' => 'Пароль',
            'email' => 'E-mail',
            'full_name' => 'ФИО',
            'date_of_birth' => 'Дата рождения',
            'gender' => 'Пол',
            'phone' => 'Телефон',
        ];
    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    public function sendEmail($user)
    {
        $htmlTemplate = $this->htmlTemplate ? $this->htmlTemplate : 'emailVerify-html';
        $textTemplate = $this->textTemplate ? $this->textTemplate : 'emailVerify-text';
        $subjectMessage = $this->subjectMessage ? $this->subjectMessage : 'Account registration at ' . Yii::$app->name;
        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => $htmlTemplate, 'text' => $textTemplate],
                    ['emailAttribute' => $this->emailAttribute, 'user' => $user, 'password' => $this->password, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->email)
                ->setSubject($subjectMessage)
                ->send();

            if (!$result) {
                return false;
            }

            return true;
        } catch (\Exception $e) {
            //
        }

        return false;
    }

    /**
     * Signs user up.
     *
     * @return bool|Int whether the creating new account was successful and email was sent
     */
    public function signup($isSendMessage = true, $hasValidateMessenger = true)
    {
        if (!$this->validate()) {
            if (!$hasValidateMessenger) {
                foreach (['telegram', 'whats_app', 'passport_id'] as $attr) {
                    if ($this->hasErrors($attr)) {
                        $this->clearErrors($attr);
                    }
                }
            }

            if (!empty($this->errors)) {
                return false;
            }
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->imageFile = UploadedFile::getInstance($this, "img");
            if ($this->imageFile) {
                $fillName = md5($this->imageFile->baseName) . time() . '_' . $this->imageFile->baseName . '.' . $this->imageFile->extension;
                $this->imageFile->saveAs(Yii::getAlias('@frontend') . '/web/uploads/users/' . $fillName);
                $this->img = $fillName;
            }

            $userDetail = UserDetail::createFromSignup($this);
            $user = User::createFromSignup($this);

            $user->save();
            $user->link('userDetail', $userDetail);
            Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_USER), $user->id);

            if ($isSendMessage) {
                $user->userDetail->sendSmsVerificationCode();

                if (!$this->sendEmail($user)) {
                    throw new Exception('Failed to send email.' . (YII_ENV == 'dev' ? '<hr>' . __FILE__ . ' ' . __LINE__ : ''));
                }

                $this->sendTelegramNotification($user);
            }

            $transaction->commit();
            return $user->id;
        } catch (Exception $e) {
            Yii::$app->session->addFlash('error', ['title' => 'Ошибка', 'body' => 'Произошла неизвестная ошибка, попробуйте позже.' . (YII_ENV == 'dev' ? '<hr>' . $e->getMessage() : '')]);
            $transaction->rollBack();
            return false;
        }
    }

    /**
     * @param mixed $htmlTemplate
     */
    public function setHtmlTemplate($htmlTemplate)
    {
        $this->htmlTemplate = $htmlTemplate;
        return $this;
    }

    /**
     * @param $emailAttribute
     * @return $this
     */
    public function setEmailAttribute($emailAttribute): self
    {
        $this->emailAttribute = $emailAttribute;
        return $this;
    }

    /**
     * @param mixed $textTemplate
     */
    public function setTextTemplate($textTemplate)
    {
        $this->textTemplate = $textTemplate;
        return $this;
    }

    /**
     * @param mixed $subjectMessage
     */
    public function setSubjectMessage($subjectMessage)
    {
        $this->subjectMessage = $subjectMessage;
        return $this;
    }

    public function randomPassword()
    {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    private function sendTelegramNotification($user)
    {
        if (!empty($user->telegram_id)) {
            $telegramNotificationService = new TelegramNotificationService();
            $telegramNotificationService->sendMessage([
                "type" => "telegram",
                "chatId" => $user->telegram_id,
                "title" => "Регистрация почти завершена",
                "description" => "Перейдите пожалуйста на Вашу почту и подтвердите профиль",
            ]);
        }
    }
}