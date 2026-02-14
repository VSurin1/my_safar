<?php

namespace common\models\service\additional_service;

use common\models\service\AdditionalService;

/**
 * This is the model class for table "orders_add_service_transfer".
 *
 * @property int $id
 * @property int $order_id
 * @property string|null $order_type
 * @property int $add_service_id
 * @property string|null $port
 * @property string|null $departure_way
 * @property string|null $departure_way_date
 * @property string|null $departure_way_time
 * @property string|null $arrival_way
 * @property string|null $arrival_way_date
 * @property string|null $arrival_way_time
 */
class OrdersAddServiceTransfer extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders_add_service_transfer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                [
                    'order_id', 'add_service_id', 'port', 'departure_way', 'departure_way_date', 'departure_way_time',
                    'arrival_way', 'arrival_way_date', 'arrival_way_time'
                ], 'required'
            ],
            [['order_id', 'add_service_id'], 'integer'],
            [['order_type'], 'string'],
            [
                [
                    'port', 'departure_way', 'departure_way_date', 'departure_way_time', 'arrival_way',
                    'arrival_way_date', 'arrival_way_time'
                ], 'string', 'max' => 255
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'port' => 'Порт',
            'departure_way' => 'Прямой рейс:',
            'departure_way_date' => 'Дата/время:',
            'departure_way_time' => 'Дата/время:',
            'arrival_way' => 'Обратный рейс:',
            'arrival_way_date' => 'Дата/время:',
            'arrival_way_time' => 'Дата/время:',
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
