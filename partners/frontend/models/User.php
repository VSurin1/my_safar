<?php

namespace partners\frontend\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use managers\frontend\models\PartnerPaymentSettings;
use common\models\partners\PaUserTransaction;
use frontend\models\PartnerTeamMember;

/**
 * User model
 *
 * @property integer $id
 * @property string $name
 * @property string $lastname
 * @property string $phone
 * @property integer $country_id
 * @property integer $site
 * @property string $address
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $verification_token
 * @property string $email
 * @property string $company_name
 * @property string $post_code
 * @property string $desc
 * @property string $auth_key
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $password write-only password
 *
 * @property string $statusText
 * @property int $daysSinceRegistration
 * @property string $fullName
 * @property PartnerTeamMember $partnerTeamMember
 * @property PaUserTransaction $userTransaction
 */
class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_DELETED = 0;
    const STATUS_WAITING_PARTNER_REQUEST = 7;
    const STATUS_INACTIVE = 9;
    const STATUS_ACTIVE = 10;

    private $pathImg = 'uploads/partners/avatars';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%pa_user}}';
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
            ['status', 'default', 'value' => self::STATUS_INACTIVE],
            ['status', 'in', 'range' => [
                self::STATUS_ACTIVE,
                self::STATUS_INACTIVE,
                self::STATUS_DELETED,
                self::STATUS_WAITING_PARTNER_REQUEST,
            ]],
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
    public static function findByVerificationToken($token) {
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

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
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
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'Подтвержден',
            self::STATUS_DELETED => 'Удален',
            self::STATUS_INACTIVE => 'Ожидает подтверждения',
            self::STATUS_WAITING_PARTNER_REQUEST => 'Заявка на регистрацию',
        ];
    }

    public function getStatusText()
    {
        return $this->getStatuses()[$this->status];
    }

    public function getDaysSinceRegistration()
    {
        $currentDate = new \DateTime();
        $registrationDate = new \DateTime(date('Y-m-d H:i:s', $this->created_at));

        $interval = $currentDate->diff($registrationDate);
        return $interval->days;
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

    public function getFullName()
    {
        return $this->lastname . ' ' . $this->name;
    }

    /**
     * @return string
     */
    public function getFullPathImg()
    {
        return Yii::getAlias('@frontend') . '/web/' . $this->pathImg . '/' . Yii::$app->user->identity->id;
    }

    /**
     * @return string
     */
    public function getPathImg()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->pathImg . '/' . Yii::$app->user->identity->id . '/' . $this->img;
    }

    public function checkSelle()
    {
        $modelPartnerPaymentSettings = PartnerPaymentSettings::findOne([
            'type' => PartnerPaymentSettings::TYPE_WIDGET,
            'slug' => PartnerPaymentSettings::SLUG_PAYMENT_WIDGET,
        ]);


        if (empty($this->userTransaction) || empty($this->userTransaction->getEarned([], false, $this->id))) {
            return false;
        }

        return ($this->userTransaction->getEarned([], false, $this->id) - $modelPartnerPaymentSettings->value) > 0;
    }

    public function getUserTransaction()
    {
        return $this->hasOne(PaUserTransaction::className(), ['partner_id' => 'id']);
    }

    public function getUserTransactions()
    {
        return $this->hasMany(PaUserTransaction::className(), ['partner_id' => 'id']);
    }

    public function getPartnerTeamMember()
    {
        return $this->hasOne(PartnerTeamMember::class, ['member_id' => 'id']);
    }
}