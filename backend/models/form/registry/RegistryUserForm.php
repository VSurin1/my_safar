<?php

namespace backend\models\form\registry;

use common\models\City;
use common\models\RBAC;
use common\models\voucher\VoucherLogo;
use Exception;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

class RegistryUserForm extends Model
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
    public $role;
    public $company_name;
    private $htmlTemplate;
    private $textTemplate;
    private $subjectMessage;
    private $emailAttribute;

    /**
     * @var UploadedFile
     */
    public $imageFile;

    public $img;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required', 'message' => 'Необходимо заполнить E-Mail'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Этот email уже зарегистрирован.'],

            ['password', 'required', 'message' => 'Необходимо заполнить пароль'],
            ['password', 'string', 'min' => 6],

            ['first_name', 'required', 'message' => 'Необходимо заполнить имя'],
            ['last_name', 'required', 'message' => 'Необходимо заполнить фамилию'],
            ['phone', 'required', 'message' => 'Необходимо заполнить телефон'],
            [['full_name', 'phone', 'first_name', 'last_name', 'middle_name', 'role'], 'string', 'max' => 255],
            ['city_id', 'required', 'message' => 'Необходимо заполнить город'],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
            [['gender'], 'in', 'range' => [UserDetail::GENDER_FEMALE, UserDetail::GENDER_MALE]],

            ['date_of_birth', 'required', 'message' => 'Необходимо заполнить дату рождения'],
            [['date_of_birth'], 'date', 'format' => 'php:Y-m-d'],

            [['img', 'company_name'], 'string', 'max' => 255],
        ];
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
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'city_id' => 'Город пребывания',
            'img' => 'Фото',
        ];
    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    public function sendEmail($user)
    {
        $htmlTemplate = $this->htmlTemplate ? $this->htmlTemplate : 'emailRegistryUserVerify-html';
        $textTemplate = $this->textTemplate ? $this->textTemplate : 'emailRegistryUserVerify-text';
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
                Yii::error('Failed to send email');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }

        return false;
    }

    /**
     * Signs user up.
     *
     * @return bool|Int whether the creating new account was successful and email was sent
     */
    public function signup($isSendMessage = true)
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

            $userDetail = UserDetail::createFromRegistryUser($this);
            $user = User::createFromRegistryUser($this);

            $user->save();
            $user->link('userDetail', $userDetail);

            if ($this->role == 'manager') {
                Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_MANAGER), $user->id);
            } else if ($this->role == 'accountant') {
                Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_ACCOUNTANT), $user->id);
            }  else if ($this->role == 'admin') {
                Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_ADMIN), $user->id);
            }

            if ($isSendMessage) {
                $user->userDetail->sendSmsVerificationCode();

                if (!$this->sendEmail($user)) {
                    Yii::$app->session->addFlash('error', 'Произошла ошибка с отправлением сообщения. Проверьте свои доступы SMTP.');
                    $transaction->rollBack();
                    Yii::$app->response->redirect(['/registry-user']);
                    Yii::$app->end();
                }
            }

            $transaction->commit();
            return $user->id;
        } catch (Exception $e) {
            Yii::$app->session->addFlash('error', 'Произошла неизвестная ошибка, попробуйте позже.');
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
}