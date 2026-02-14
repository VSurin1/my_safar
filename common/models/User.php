<?php

namespace common\models;

use backend\models\AuthItem;
use common\models\agent\SubAgent;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use common\models\voucher\VoucherLogo;
use Exception;
use managers\frontend\models\MaManagerPartner;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
use yii\web\IdentityInterface;
use common\models\ExcursionRequest;
use common\models\hotel\HotelOrder;
use common\models\avia\AviaTicketOrder;

/**
 * User model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $verification_token
 * @property string $email
 * @property string $auth_key
 * @property integer $status
 * @property integer $send_mail_tour
 * @property integer $send_mail_visa
 * @property integer $send_mail_transfer
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer|null $autherization_at
 * @property integer|null $reset_password_at
 * @property string $password
 * @property string $ref_link
 * @property string $passport_id
 * @property string $whats_app
 * @property string $whats_app_id
 * @property string $telegram
 * @property string $telegram_id
 * @property string $inn
 * @property string $bank
 * @property string $checking_account
 * @property string $bik
 *
 * @property Order[] $orders
 * @property int $countOrders
 * @property UserDetail $userDetail
 * @property AgentGeneralInformation $agentGeneralInformation
 * @property AgentContact $agentContact
 * @property AuthItem[] $roles
 * @property string $currencyBalance
 * @property-read string $fullName
 * @property-read string $fullNameWithMiddleName
 * @property-read yii\rbac\Role $firstRole
 * @property-read SubAgent $subAgent
 * @property-read SubAgent $agent
 * @property-read SubAgent[] $agents
 * @property-read SubAgent[] $subAgents
 */
class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_DELETED = 0;
    const STATUS_WAITING_ACTIVATION = 8;
    const STATUS_INACTIVE = 9;
    const STATUS_ACTIVE = 10;

    public $password;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email'], 'required', 'message' => Yii::t('app', 'Укажите почту')],
            [['email'], 'email', 'message' => Yii::t('app','Значение «E-mail» не является правильным email адресом.')],
            ['email', 'unique'],
            [
                ['autherization_at', 'reset_password_at', 'send_mail_tour', 'send_mail_visa', 'send_mail_transfer'],
                'integer'
            ],
            ['status', 'default', 'value' => self::STATUS_INACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
            ['password', 'string', 'min' => 6],
            [['whats_app', 'whats_app_id', 'telegram', 'telegram_id'], 'filter', 'filter' => function ($value) {
                $value = trim($value);
                return $value === '' ? NULL : $value;
            }],
            [['passport_id', 'whats_app', 'whats_app_id', 'telegram', 'telegram_id'], 'string', 'max' => 50, 'skipOnEmpty' => true],
            [['passport_id', 'whats_app', 'whats_app_id', 'telegram', 'telegram_id'], 'safe'],
            [['password_hash'], 'safe'],
            [['inn', 'bank', 'checking_account', 'bik'], 'string', 'max' => 100, 'skipOnEmpty' => true],
            [['inn', 'bank', 'checking_account', 'bik'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Логин',
            'status' => 'Статус',
            'send_mail_tour' => 'Отправка сообщения по турам',
            'send_mail_visa' => 'Отправка сообщения по визе',
            'send_mail_transfer' => 'Отправка сообщения по трансферу',
            'created_at' => 'Зарегестрирован',
            'inn' => 'ИНН',
            'bank' => 'Банк',
            'checking_account' => 'Расчетный счет',
            'bik' => 'БИК',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * Finds user by email all users
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmailALLUsers($email)
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Finds user by verification email token
     *
     * @param string $token verify email token
     * @return static|null
     */
    public static function findByVerificationToken($token)
    {
        return static::findOne([
            'verification_token' => $token,
            'status' => self::STATUS_INACTIVE
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int)substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new token for email verification
     */
    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new referral link
     */
    public function generateReferralLink()
    {
        $this->ref_link = Yii::$app->security->generateRandomString(10) . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasOne(Order::class, ['user_id' => 'id'])->inverseOf('user');
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountOrders($status = false)
    {
        if ($status !== false) {
            return $this->hasMany(Order::class, ['user_id' => 'id'])->inverseOf('user')->where(['status' => $status])->count();
        }

        return $this->hasMany(Order::class, ['user_id' => 'id'])->inverseOf('user')->count();
    }

    /**
     * Gets query for [[TransferOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountTransfers($status = false)
    {
        if ($status !== false) {
            return $this->hasMany(TransferOrder::class, ['user_id' => 'id'])->inverseOf('user')->where(['status' => $status])->count();
        }

        return $this->hasMany(TransferOrder::class, ['user_id' => 'id'])->inverseOf('user')->count();
    }

    /**
     * Gets query for [[VisaOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountVisaOrder($status = false)
    {
        if ($status !== false) {
            return $this->hasMany(VisaOrder::class, ['user_id' => 'id'])->inverseOf('user')->where(['status' => $status])->count();
        }

        return $this->hasMany(VisaOrder::class, ['user_id' => 'id'])->inverseOf('user')->count();
    }

    /**
     * Gets query for [[ExcursionRequest]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountExcursionRequest($status = false)
    {
        if ($status !== false) {
            return $this->hasMany(ExcursionRequest::class, ['user_id' => 'id'])->inverseOf('user')->where(['status' => $status])->count();
        }

        return $this->hasMany(ExcursionRequest::class, ['user_id' => 'id'])->inverseOf('user')->count();
    }

    /**
     * Gets query for [[HotelOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountHotelOrder($status = false)
    {
        if ($status !== false) {
            return $this->hasMany(HotelOrder::class, ['user_id' => 'id'])->inverseOf('user')->where(['status' => $status])->count();
        }

        return $this->hasMany(HotelOrder::class, ['user_id' => 'id'])->inverseOf('user')->count();
    }

    /**
     * Gets query for [[AviaTicketOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountAviaOrder($status = false)
    {
        if ($status !== false) {
            return $this->hasMany(AviaTicketOrder::class, ['user_id' => 'id'])->inverseOf('user')->where(['status' => $status])->count();
        }

        return $this->hasMany(AviaTicketOrder::class, ['user_id' => 'id'])->inverseOf('user')->count();
    }

    /**
     * Gets query for [[UserDetail]].
     *
     * @return ActiveQuery
     */
    public function getUserDetail()
    {
        return $this->hasOne(UserDetail::class, ['user_id' => 'id'])->inverseOf('user');
    }

    /**
     * Gets query for [[AgentGeneralInformation]].
     *
     * @return ActiveQuery
     */
    public function getAgentGeneralInformation()
    {
        return $this->hasOne(AgentGeneralInformation::class, ['user_id' => 'id'])->inverseOf('user');
    }

    /**
     * Gets query for [[AgentContact]].
     *
     * @return ActiveQuery
     */
    public function getAgentContact()
    {
        return $this->hasOne(AgentContact::class, ['user_id' => 'id'])->inverseOf('user');
    }

    public function getCurrencyBalance()
    {
        $result = UserTransaction::getBalance($this->id);
        return Yii::$app->formatter->asCurrency($result, 'KGS');
    }

    /**
     * Gets query for [[UserDetail]].
     *
     * @return ActiveQuery
     * @throws InvalidConfigException
     */
    public function getRoles()
    {
        return $this->hasMany(AuthItem::class, ['name' => 'item_name'])
            ->viaTable('auth_assignment', ['user_id' => 'id']);
    }

    /**
     * @return bool
     */
    public function isAgent()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_AGENT]);
    }

    /**
     * @return bool
     */
    public function isUser()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_USER]);
    }

    /**
     * @return bool
     */
    public function isAdmin()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_ADMIN]);
    }

    /**
     * @return bool
     */
    public function isManager()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_MANAGER]);
    }

    /**
     * @return bool
     */
    public function isAccountant()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_ACCOUNTANT]);
    }

    /**
     * @return bool
     */
    public function isTopManager()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_TOP_MANAGER]);
    }

    /**
     * @return bool
     */
    public function isDeveloper()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_DEVELOPER]);
    }

    /**
     * @return bool
     */
    public function isOwner()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_OWNER]);
    }

    /**
     * @return bool
     */
    public function isWriter()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_WRITER]);
    }

    /**
     * @return bool
     */
    public function isSubAgent()
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return isset($roles[RBAC::ROLE_SUB_AGENT]);
    }

    /**
     * @return yii\rbac\Role
     */
    public function getFirstRole()
    {
        $roles = array_reverse(Yii::$app->authManager->getRolesByUser($this->id));
        unset($roles[RBAC::ROLE_GUEST]);
        return array_pop($roles);
    }

    /**
     * @return array
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'Активный',
            self::STATUS_WAITING_ACTIVATION => 'Агент ждет подтверждения',
            self::STATUS_INACTIVE => 'Ждет подтверждения email',
            self::STATUS_DELETED => 'Заблокирован',
        ];
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function confirm()
    {
        if ($this->status != User::STATUS_INACTIVE) {
            throw new Exception('User already activated.');
        }
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->status = self::STATUS_ACTIVE;

            if ($this->save()) {
                $transaction->commit();
            }

            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'agentConfirmed-html', 'text' => 'agentConfirmed-text'],
                    ['user' => $this, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->email)
                ->setSubject('Ваш аккаунт активирован на ' . Yii::$app->name)
                ->send();

            if (!$resultSentMessage) {
                throw new Exception('Failed to send email.');
            }

            return $resultSentMessage;
        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->addFlash('error', 'Произошла ошибка отправки сообщения.');
            return false;
        }

    }

    /**
     * @return bool
     * @throws Exception
     */
    public function activeAgent()
    {
        if ($this->status != User::STATUS_WAITING_ACTIVATION) {
            throw new Exception('Agent already activated.');
        }
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->status = self::STATUS_ACTIVE;

            $success = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'agentConfirmed-html', 'text' => 'agentConfirmed-text'],
                    ['user' => $this, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->email)
                ->setSubject('Ваш аккаунт активирован на ' . Yii::$app->name)
                ->send();

            if (!$success) {
                throw new Exception('Failed to send email.');
            }

            $success = $success && $this->save();
            $transaction->commit();
            return $success;
        } catch (Exception $e) {
            Yii::$app->session->addFlash('error', ['title' => 'Ошибка', 'body' => 'Произошла неизвестная ошибка, попробуйте позже.' . (YII_ENV == 'dev' ? '<hr>' . $e->getMessage() : '')]);
            $transaction->rollBack();
            return false;
        }

    }

    /**
     * @return bool
     * @throws Exception
     */
    public function ban()
    {
        if ($this->status != self::STATUS_ACTIVE || !yii::$app->user->can(RBAC::PERMISSION_BAN, ['targetUser' => $this])) {
            throw new ForbiddenHttpException('У вас недостаточно прав для блокировки этого пользователя.');
        }
        $this->status = self::STATUS_DELETED;
        return $this->save();
    }

    /**
     * @return bool
     * @throws Exception
     */
    public function unban()
    {
        if ($this->status != self::STATUS_DELETED || !yii::$app->user->can(RBAC::PERMISSION_BAN, ['targetUser' => $this])) {
            throw new ForbiddenHttpException('У вас недостаточно прав для разблокировки этого пользователя.');
        }
        $this->status = self::STATUS_ACTIVE;
        return $this->save();
    }

    public function makeManager()
    {
        if ($this->status != User::STATUS_ACTIVE || !yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)) {
            throw new ForbiddenHttpException('У вас недостаточно прав что бы назначить этого пользователя менеджером.');
        }
        Yii::$app->authManager->revokeAll($this->id);
        Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_MANAGER), $this->id);
    }

    public function makeTopManager()
    {
        if ($this->status != User::STATUS_ACTIVE || !yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)) {
            throw new ForbiddenHttpException('У вас недостаточно прав что бы назначить этого пользователя старшим менеджером.');
        }
        Yii::$app->authManager->revokeAll($this->id);
        Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_TOP_MANAGER), $this->id);
    }

    public function makeAccountant()
    {
        if ($this->status != User::STATUS_ACTIVE || !yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)) {
            throw new ForbiddenHttpException('У вас недостаточно прав что бы назначить этого пользователя бухгалтером.');
        }
        Yii::$app->authManager->revokeAll($this->id);
        Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_ACCOUNTANT), $this->id);
    }

    public function makeAdmin()
    {
        if ($this->status != User::STATUS_ACTIVE || !yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)) {
            throw new ForbiddenHttpException('У вас недостаточно прав что бы назначить этого пользователя администратором.');
        }
        Yii::$app->authManager->revokeAll($this->id);
        Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_ADMIN), $this->id);
    }


    public function makeWriter()
    {
        if ($this->status != User::STATUS_ACTIVE || !yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)) {
            throw new ForbiddenHttpException('У вас недостаточно прав что бы назначить этого пользователя копирайтером.');
        }
        Yii::$app->authManager->revokeAll($this->id);
        Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_WRITER), $this->id);
    }

    public function makeUser()
    {
        if (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS)) {
            Yii::$app->authManager->revokeAll($this->id);
            Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_USER), $this->id);
        } else {
            throw new ForbiddenHttpException('У вас недостаточно прав что бы назначить этого пользователя пользователем.');
        }
    }

    public static function getStaffIds()
    {
       $model = AuthAssignment::find()
        ->select('user_id')
        ->where([
            'item_name' => ['accountant', 'admin', 'manager', 'top-manager']
        ])->asArray()->indexBy('user_id')->all();

       return ArrayHelper::getColumn($model, 'user_id');
    }

    public function getCountUserByRole($roleName)
    {
        return self::find()
            ->joinWith(['roles'])
            ->andFilterWhere(['=', '{{%auth_item}}.name', $roleName])
            ->count();
    }

    public function getManagerPartners()
    {
        $result = MaManagerPartner::find()->where(['manager_id' => Yii::$app->user->id])->asArray()->all();
        return ArrayHelper::getColumn($result, 'partner_id', 'partner_id');
    }

    /**
     * @return ActiveQuery
     */
    public function getSubAgent(): ActiveQuery
    {
        return $this->hasOne(SubAgent::class, ['sub_agent_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getAgent(): ActiveQuery
    {
        return $this->hasOne(SubAgent::class, ['agent_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getSubAgents(): ActiveQuery
    {
        return $this->hasMany(SubAgent::class, ['sub_agent_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getAgents(): ActiveQuery
    {
        return $this->hasMany(SubAgent::class, ['agent_id' => 'id']);
    }

    public static function checkDetails(): bool
    {
        $inn = Yii::$app->user->identity->agentContact->inn ?? Yii::$app->user->identity->inn ?? false;
        $passportId = Yii::$app->user->identity->passport_id ?? false;
        $bank = Yii::$app->user->identity->bank ?? false;
        $checkingAccount = Yii::$app->user->identity->checking_account ?? false;

        if (Yii::$app->user->identity && Yii::$app->user->identity->isAgent()) {
            return $inn && $passportId && $bank && $checkingAccount;
        }

        return $inn && $passportId;
    }
}
