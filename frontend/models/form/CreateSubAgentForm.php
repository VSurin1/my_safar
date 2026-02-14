<?php

namespace frontend\models\form;

use common\models\agent\SubAgent;
use common\models\RBAC;
use common\models\voucher\VoucherLogo;
use Exception;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

class CreateSubAgentForm extends Model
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
            ['email', 'required', 'message' => 'E-Mail'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Этот email уже зарегистрирован.'],

            ['first_name', 'required', 'message' => Yii::t('app', 'Имя')],
            ['last_name', 'required', 'message' => Yii::t('app', 'Фамилия')],
            ['middle_name', 'required', 'message' => Yii::t('app', 'Отчество')],
            ['phone', 'required', 'message' => Yii::t('app', 'Телефон')],
            ['city_id', 'required', 'message' => Yii::t('app', 'Город')],
            [['full_name', 'phone', 'first_name', 'last_name', 'middle_name'], 'string', 'max' => 255],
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
            'middle_name' => 'Отчество',
            'city_id' => 'Город'
        ];
    }

    /**
     * Sends confirmation email to sub agent
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    public function sendEmail($user)
    {
        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'emailVerifySubAgent-html'],
                    ['emailAttribute' => $this->emailAttribute, 'user' => $user, 'password' => $this->password, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($user->email)
                ->setSubject('Регистрация субагента')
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
     * @return bool|Int whether the creating new account was successful and email was sent
     */
    public function signup($isSendMessage = true)
    {
        if (!$this->validate()) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {

            $userDetail = UserDetail::createFromSignup($this);
            $user = User::createFromSignup($this);
            $user->save();
            $user->link('userDetail', $userDetail);
            Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_SUB_AGENT), $user->id);
            (new SubAgent(['agent_id' => Yii::$app->user->identity->id, 'sub_agent_id' => $user->id]))->save();

            if (!$this->sendEmail($user)) {
                throw new Exception('Failed to send email.');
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
}