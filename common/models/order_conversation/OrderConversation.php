<?php

namespace common\models\order_conversation;

use common\models\avia\AviaTicketOrder;
use common\models\hotel\HotelOrder;
use common\models\Order;
use common\models\transfer\TransferOrder;
use common\models\User;
use common\models\visa\VisaOrder;
use Yii;

/**
 * This is the model class for table "order_conversations".
 *
 * @property int $id
 * @property int $order_id
 * @property string $order_type
 * @property int $user_id
 * @property int $is_admin
 * @property string $message
 * @property int $status
 * @property int $deleted_at
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 * @property Order|VisaOrder|TransferOrder|HotelOrder|AviaTicketOrder $order
 */
class OrderConversation extends \yii\db\ActiveRecord
{
    const STATUS_NEW = 1;
    const STATUS_READ = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_conversations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'order_type', 'user_id', 'message', 'created_at', 'updated_at'], 'required'],
            [['order_id', 'user_id', 'is_admin', 'status', 'deleted_at', 'created_at', 'updated_at'], 'integer'],
            [['order_type', 'message'], 'string'],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public static function countAdminMessages(int $orderId, string $orderType)
    {
        return self::find()
            ->where(['status' => self::STATUS_NEW, 'order_type' => $orderType, 'order_id' => $orderId])
            ->andWhere(['!=', 'user_id', Yii::$app->user->id])
            ->count();
    }

    public static function countUserMessages(int $orderId, string $orderType)
    {
        return self::find()
            ->where(['status' => self::STATUS_NEW, 'order_type' => $orderType, 'order_id' => $orderId])
            ->andWhere(['is_admin' => 0])
            ->count();
    }

    public function getOrder()
    {
        if ($this->order_type === 'tour') {
            return $this->hasOne(Order::className(), ['id' => 'order_id']);
        } elseif ($this->order_type === 'visa') {
            return $this->hasOne(VisaOrder::className(), ['id' => 'order_id']);
        } elseif ($this->order_type === 'transfer') {
            return $this->hasOne(TransferOrder::className(), ['id' => 'order_id']);
        } elseif ($this->order_type === 'hotel') {
            return $this->hasOne(HotelOrder::className(), ['id' => 'order_id']);
        } elseif ($this->order_type === 'avia') {
            return $this->hasOne(AviaTicketOrder::className(), ['id' => 'order_id']);
        }

        return false;
    }
}
