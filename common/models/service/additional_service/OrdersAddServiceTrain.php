<?php

namespace common\models\service\additional_service;

use common\models\service\AdditionalService;

/**
 * This is the model class for table "orders_add_service_train".
 *
 * @property int $id
 * @property int $order_id
 * @property string $order_type
 * @property int $add_service_id
 * @property string $departure_way
 * @property string $arrival_way
 * @property string $date
 * @property int $service
 * @property string $departure_way_return
 * @property string $arrival_way_return
 * @property string $date_return
 * @property int $service_return
 * @property bool $is_return
 */
class OrdersAddServiceTrain extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders_add_service_train';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'add_service_id', 'service', 'order_type', 'departure_way', 'arrival_way', 'date'], 'required'],
            [['order_id', 'add_service_id', 'service', 'service_return', 'is_return'], 'integer'],
            [['order_type'], 'string'],
            [['departure_way', 'arrival_way', 'date', 'departure_way_return', 'arrival_way_return', 'date_return',], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'departure_way' => 'Откуда',
            'arrival_way' => 'Куда',
            'date' => 'Дата/время',
            'departure_way_return' => 'Откуда',
            'arrival_way_return' => 'Куда',
            'date_return' => 'Дата/время',
            'is_return' => 'Билет обратно',
            'service_return' => 'Сервис',
            'service' => 'Сервис',
        ];
    }

    /**
     * Gets query for [[AdditionalService]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAdditionalService()
    {
        return $this->hasOne(AdditionalService::className(), ['id' => 'add_service_id']);
    }
}
