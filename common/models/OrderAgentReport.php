<?php

namespace common\models;

/**
 * This is the model class for table "order_agent_reports".
 *
 * @property int $id
 * @property int $order_id
 * @property float|null $ticket
 * @property float|null $visa
 * @property float|null $insurance
 * @property float|null $apartment
 * @property float|null $transfer
 * @property float|null $other
 * @property float|null $agency_reward
 * @property string|null $status
 *
 * @property Order $order
 */
class OrderAgentReport extends \yii\db\ActiveRecord
{
    public $price = null;
    public $tour_name = null;
    public $customer = null;
    public $time_departure = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_agent_reports';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id'], 'required'],
            [['order_id'], 'integer'],
            [['ticket', 'visa', 'insurance', 'apartment', 'transfer', 'other', 'price', 'agency_reward'], 'number'],
            [['status', 'tour_name', 'time_departure', 'customer'], 'string'],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::className(), 'targetAttribute' => ['order_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'ticket' => 'Ticket',
            'visa' => 'Visa',
            'insurance' => 'Insurance',
            'apartment' => 'Apartment',
            'transfer' => 'Transfer',
            'other' => 'Other',
            'status' => 'Status',
            'agency_reward' => 'Agency reward',
        ];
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
}
