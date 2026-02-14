<?php

namespace common\models;

use common\models\avia\AviaTicketOrder;
use common\models\hotel\HotelOrder;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "order_comment".
 *
 * @property int $id
 * @property int $order_id ID заявки
 * @property string $type Тип заявки
 * @property string $comment Текст комментария
 * @property string|null $created_at Дата создания
 * @property string|null $updated_at Дата редактирования
 * @property Order $orderTour
 * @property VisaOrder $orderVisa
 * @property TransferOrder $orderTransfer
 * @property HotelOrder $orderHotel
 */
class OrderComment extends ActiveRecord
{
    const TYPE_TOUR = 'tour';
    const TYPE_AVIA = 'avia';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_HOTEL = 'hotel';
    const TYPE_VISA = 'visa';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_comment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'type', 'comment'], 'required'],
            [['order_id'], 'integer'],
            [['type', 'comment'], 'string'],
            [['type'], 'in', 'range' => [self::TYPE_TOUR, self::TYPE_AVIA, self::TYPE_TRANSFER, self::TYPE_HOTEL, self::TYPE_VISA]],
            [['created_at', 'updated_at'], 'safe'],
            [['order_id', 'type'], 'unique', 'targetAttribute' => ['order_id', 'type'], 'message' => 'Для одной заявки может быть только один комментарий данного типа.'],
        ];
    }

    /**
     * Автоматическое добавление времени создания.
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    /**
     * Gets query for [[OrderTour]].
     *
     * @return ActiveQuery
     */
    public function getOrderTour()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id'])
            ->inverseOf('orderComment');
    }

    /**
     * Gets query for [[OrderVisa]].
     *
     * @return ActiveQuery
     */
    public function getOrderVisa()
    {
        return $this->hasOne(VisaOrder::class, ['id' => 'order_id'])
            ->inverseOf('orderComment');
    }

    /**
     * Gets query for [[OrderTransfer]].
     *
     * @return ActiveQuery
     */
    public function getOrderTransfer()
    {
        return $this->hasOne(TransferOrder::class, ['id' => 'order_id'])
            ->inverseOf('orderComment');
    }

    /**
     * Gets query for [[OrderHotel]].
     *
     * @return ActiveQuery
     */
    public function getOrderHotel()
    {
        return $this->hasOne(HotelOrder::class, ['id' => 'order_id'])
            ->inverseOf('orderComment');
    }

    /**
     * Gets query for [[OrderAvia]].
     *
     * @return ActiveQuery
     */
    public function getOrderAvia()
    {
        return $this->hasOne(AviaTicketOrder::class, ['id' => 'order_id'])
            ->inverseOf('orderComment');
    }

}
