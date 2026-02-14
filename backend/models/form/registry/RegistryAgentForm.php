<?php

namespace backend\models\form\registry;

use common\models\City;
use common\models\RBAC;
use common\models\voucher\VoucherLogo;
use Exception;
use frontend\models\AgentContact;
use frontend\models\AgentGeneralInformation;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use yii\base\Model;
use yii\web\UploadedFile;

class RegistryAgentForm extends Model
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
    public $company_name;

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
    public $inn;

    /* other info */
    public $role;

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
            [['email'], 'trim'],
            ['email', 'required', 'message' => 'Необходимо заполнить E-Mail'],
            [['email'], 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Этот email уже зарегистрирован.'],

            [['phone'], 'required', 'message' => 'Необходимо заполнить номер телефона'],
            [['full_name', 'phone', 'position'], 'string', 'max' => 255],
            [['gender'], 'in', 'range' => [UserDetail::GENDER_FEMALE, UserDetail::GENDER_MALE]],

            [['date_of_birth'], 'date', 'format' => 'php:Y-m-d'],
            /***************************************/
            [['name'], 'unique', 'targetClass' => AgentGeneralInformation::class],
            [['legal_name'], 'unique', 'targetClass' => AgentContact::class],
            ['inn', 'required', 'message' => 'Необходимо заполнить ИНН'],
            ['legal_name', 'required', 'message' => 'Необходимо заполнить юридическое название'],
            ['city_id', 'required', 'message' => 'Необходимо заполнить город'],
            [['inn', 'name', 'legal_name', 'full_name_head', 'legal_address', 'economic_activities_code', 'ogrn', 'registry_number', 'role'], 'string', 'max' => 255],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
            ['site', 'url', 'defaultScheme' => 'http', 'enableIDN' => true],

            ['password', 'required', 'message' => 'Необходимо заполнить пароль'],
            ['password', 'string', 'min' => 6],

            [['img', 'company_name'], 'string', 'max' => 255],
        ];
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
            'inn' => 'ИНН',
            'legal_name' => 'Юридическое название',
            'economic_activities_code' => 'Код по ОКВЭД',
            'site' => 'Сайт',
            'ogrn' => 'ОГРН',
            'registry_number' => 'Реестровый номер',
            'city_id' => 'Город',
            'password' => 'Пароль',
            'phone' => 'Номер телефона',
            'img' => 'Фото'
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
                    ['html' => 'emailRegistryUserVerify-html', 'text' => 'emailRegistryUserVerify-text'],
                    ['user' => $user, 'password' => $this->password, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->email)
                ->setSubject('Account registration at ' . Yii::$app->name)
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

            $userDetail = UserDetail::createFromRegistryUser($this);
            $user = User::createFromRegistryUser($this);
            $user->save();

            $agentContact = AgentContact::createFromRegistryUser($this);

            $user->link('userDetail', $userDetail);
            $user->link('agentContact', $agentContact);
            Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_AGENT), $user->id);

            if (!$this->sendEmail($user)) {
                Yii::$app->session->addFlash('error', 'Произошла ошибка с отправлением сообщения. Проверьте свои доступы SMTP.');
                $transaction->rollBack();
                Yii::$app->response->redirect(['/registry-user']);
                Yii::$app->end();
            }

            $transaction->commit();
            return true;
        } catch (Exception $e) {
            Yii::$app->session->addFlash('error', 'Произошла неизвестная ошибка, попробуйте позже.');
            $transaction->rollBack();
            return false;
        }
    }
}