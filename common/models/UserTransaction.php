<?php

namespace common\models;

use common\models\agent\SubAgent;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "user_transaction".
 *
 * @property int $id
 * @property int $user_id
 * @property int $date
 * @property int $type
 * @property float $amount
 * @property int $object_id
 * @property string $desc
 *
 * @property User $user
 */
class UserTransaction extends \yii\db\ActiveRecord
{
    const TYPE_ERROR = 1;
    const TYPE_PAID = 2;
    const TYPE_REPLENISHED = 3;
    const TYPE_REFERRAL = 4;

    const TYPE_FREEDOM_PAY_TOUR = 5;
    const TYPE_FREEDOM_PAY_TRANSFER = 6;
    const TYPE_FREEDOM_PAY_VISA = 7;
    const TYPE_FREEDOM_PAY_EXCURSION = 8;

    const TYPE_FREEDOM_PAY_HOTEL = 9;

    const TYPE_FREEDOM_PAY_AVIA = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'type', 'amount'], 'required', 'message' => 'Значение не может быть пустым'],
            [['user_id', 'date', 'type', 'order_id'], 'integer'],
            [['date'], 'default', 'value' => time()],
            [['amount'], 'number'],
            [['order_id'], 'safe'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['desc'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'date' => 'Дата',
            'type' => 'Тип',
            'amount' => 'Сумма',
            'order_id' => 'Order ID',
            'desc' => 'Описание',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::className(), ['id' => 'order_id']);
    }

    /**
     * Gets the related UserTransactionCurrency model.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserTransactionCurrency()
    {
        return $this->hasOne(UserTransactionCurrency::class, ['transaction_id' => 'id']);
    }

    public static function getTypes()
    {
        return [
            self::TYPE_ERROR => Yii::t('app', 'Ошибка'),
            self::TYPE_PAID => Yii::t('app', 'Оплачено'),
            self::TYPE_REPLENISHED => Yii::t('app', 'Пополнено'),
            self::TYPE_REFERRAL => Yii::t('app', 'Реферальная программа'),
            self::TYPE_FREEDOM_PAY_TOUR => Yii::t('app', 'Оплачено'),
            self::TYPE_FREEDOM_PAY_TRANSFER => Yii::t('app', 'Оплачено'),
            self::TYPE_FREEDOM_PAY_VISA => Yii::t('app', 'Оплачено'),
            self::TYPE_FREEDOM_PAY_EXCURSION => Yii::t('app', 'Оплачено'),
            self::TYPE_FREEDOM_PAY_HOTEL => Yii::t('app', 'Оплачено'),
        ];
    }

    public static function getBalance($userId)
    {
        $user = User::findOne($userId);

        $userIds = [];
        $balanceUserId = $userId;
        if ($user->isAgent()) {
            $userIds = ArrayHelper::getColumn($user->agents, 'sub_agent_id');
        } elseif ($user->isSubAgent() && !empty($user->subAgent->agent_id)) {
            $balanceUserId = $user->subAgent->agent_id;
            $user = User::findOne($balanceUserId);
            $userIds = ArrayHelper::getColumn($user->agents, 'sub_agent_id');
        }

        $userIds = array_merge([$balanceUserId], $userIds);
        $paid = self::find()->where(['user_id' => $userIds, 'type' => self::TYPE_PAID])->sum('amount');

        $replenished = self::find()->where(['user_id' => $userIds, 'type' => self::TYPE_REPLENISHED])->sum('amount');

        return $replenished - $paid;
    }

    public static function balanceUp($id)
    {
        $modelUserTransaction = new self([
            'type' => self::TYPE_REPLENISHED,
            'date' => time(),
            'user_id' => $id,
            'desc' => 'Пополнение счета',
        ]);

        if (
            $modelUserTransaction->load(Yii::$app->request->post())
            && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS))
            && $modelUserTransaction->save()
        ) {
            Yii::$app->session->setFlash('success', ['title' => 'Баланс пополнен']);
        }
    }

    public static function getBonus()
    {
        $model = self::find()->where(['user_id' => Yii::$app->user->identity->id, 'type' => self::TYPE_REFERRAL])->sum('amount');
        if ($model) {
            return $model;
        }

        return 0;
    }
}
