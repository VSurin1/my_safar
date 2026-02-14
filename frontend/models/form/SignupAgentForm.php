<?php

namespace frontend\models\form;

use common\models\City;
use common\models\RBAC;
use common\models\voucher\VoucherLogo;
use common\services\telegram\TelegramNotificationService;
use Exception;
use frontend\models\AgentContact;
use frontend\models\AgentGeneralInformation;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

class SignupAgentForm extends Model
{
    /* user */
    public $username;
    public $email;
    public $full_name;
    public $first_name;
    public $last_name;
    public $date_of_birth;
    public $gender;
    public $phone;
    public $position;
    public $password;
    public $password_repeat;

    /* agent info */
    public $name;
    public $full_name_head;
    public $legal_address;
    public $economic_activities_code;
    public $site;
    public $ogrn;
    public $registry_number;

    /* agent contact */
    public $city_id;
    public $legal_name;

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
            [['email'], 'trim'],
            ['email', 'required', 'message' => 'E-Mail'],
            [['email'], 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Этот email уже зарегистрирован.'],

            [['phone'], 'required', 'message' => 'Номер телефона'],
            [['full_name', 'phone', 'position'], 'string', 'max' => 255],
            [['gender'], 'in', 'range' => [UserDetail::GENDER_FEMALE, UserDetail::GENDER_MALE]],

            [['date_of_birth'], 'date', 'format' => 'php:Y-m-d'],
            /***************************************/
            [['name'], 'unique', 'targetClass' => AgentGeneralInformation::class],
            [['legal_name'], 'unique', 'targetClass' => AgentContact::class],
            ['legal_name', 'required', 'message' => 'Юридическое название'],
            ['city_id', 'required', 'message' => 'Город'],
            [['name', 'legal_name', 'full_name_head', 'legal_address', 'economic_activities_code', 'ogrn', 'registry_number'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
            ['site', 'url', 'defaultScheme' => 'http', 'enableIDN' => true],

            ['password', 'required', 'message' => 'Пароль'],
            ['password', 'string', 'min' => 6],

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
                    var whatsAppVal = $('#signupagentform-whats_app').val();
                    return !whatsAppVal; 
                }"
            ],

            [['whats_app'], 'required',
                'when' => function ($model) {
                    return empty($model->telegram);
                },
                'message' => 'Заполните хотя бы одно поле: Telegram или WhatsApp.',
                'whenClient' => "function (attribute, value) {
                    var telegramVal = $('#signupagentform-telegram').val();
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
            'email' => 'E-mail',
            'full_name' => 'ФИО',
            'date_of_birth' => 'Дата рождения',
            'gender' => 'Пол',
            'position' => 'Должность',
            'legal_name' => 'Юридическое название',
            'economic_activities_code' => 'Код по ОКВЭД',
            'site' => 'Сайт',
            'ogrn' => 'ОГРН',
            'registry_number' => 'Реестровый номер',
            'city_id' => 'Город',
            'password' => 'Пароль',
        ];
    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                    ['user' => $user, 'password' => $this->password, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->email)
                ->setSubject('Account registration at ' . Yii::$app->name)
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }

        return false;
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function signup()
    {
        if (!$this->validate()) {
            return false;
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

            $agentContact = AgentContact::createFromSignup($this);

            $user->link('userDetail', $userDetail);
            $user->link('agentContact', $agentContact);
            Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_AGENT), $user->id);

            if (!$this->sendEmail($user)) {
                throw new Exception('Failed to send email.');
            }

            $this->sendTelegramNotification($user);

            $transaction->commit();
            return true;
        } catch (Exception $e) {
            Yii::$app->session->addFlash('error', ['title' => 'Ошибка', 'body' => 'Произошла неизвестная ошибка, попробуйте позже.' . (YII_ENV == 'dev' ? '<hr>' . $e->getMessage() : '')]);
            $transaction->rollBack();
            return false;
        }
    }

    private function sendTelegramNotification($user)
    {
        if ($user->telegram_id) {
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