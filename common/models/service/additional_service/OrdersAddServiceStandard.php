<?php

namespace common\models\service\additional_service;

use common\models\service\AdditionalService;

/**
 * This is the model class for table "orders_add_service_standard".
 *
 * @property int $id
 * @property int $order_id
 * @property string|null $order_type
 * @property int $add_service_id
 *
 * @property AdditionalService $additionalService
 */
class OrdersAddServiceStandard extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders_add_service_standard';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'add_service_id', 'order_type'], 'required'],
            [['order_id', 'add_service_id'], 'integer'],
            [['order_type'], 'string'],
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
