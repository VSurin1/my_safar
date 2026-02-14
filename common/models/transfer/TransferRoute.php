<?php

namespace common\models\transfer;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\transfer\TransferRouteCountry;
use common\models\transfer\TransferRouteCity;
use common\models\transfer\TransferRouteTypeTransfer;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "transfer_route".
 *
 * @property int $id
 * @property string $place_departure
 * @property string $place_arrival
 * @property float $price
 * @property string $transfer_order_desc
 * @property string $transfer_order_notation
 *
 * @property TransferRouteBasketInfo[] $transferRouteBasketInfo
 * @property TransferRouteCity[] $transferRouteCity
 * @property TransferRouteCountry[] $transferRouteCountry
 * @property TransferRouteTypeTransfer[] $transferRouteTypeTransfer
 */
class TransferRoute extends \yii\db\ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transfer_route';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['place_departure', 'place_arrival', 'price'], 'required'],
            [['is_deleted'], 'integer'],
            [['price'], 'number'],
            [['place_departure', 'place_arrival'], 'string', 'max' => 255],
            [['transfer_order_desc', 'transfer_order_notation'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'place_departure' => 'Место отправления',
            'place_arrival' => 'Место прибытия',
            'price' => 'Цена за маршрут',
            'transfer_order_desc' => 'Описание для страницы заказа',
            'transfer_order_notation' => 'Пометка для страницы заказа',
        ];
    }

    /**
     * Gets query for [[TransferRouteBasketInfo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransferRouteBasketInfo()
    {
        return $this->hasMany(TransferRouteBasketInfo::class, ['transfer_route_id' => 'id']);
    }

    /**
     * Gets query for [[TransferRouteCity]]
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransferRouteTypeTransfer()
    {
        return $this->hasOne(TransferRouteTypeTransfer::class, ['transfer_route_id' => 'id']);
    }

    /**
     * Gets query for [[TransferRouteCountry]]
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransferRouteCountry()
    {
        return $this->hasOne(TransferRouteCountry::class, ['transfer_route_id' => 'id']);
    }

    /**
     * Gets query for [[TransferRouteCity]]
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransferRouteCity()
    {
        return $this->hasOne(TransferRouteCity::class, ['transfer_route_id' => 'id']);
    }
}
