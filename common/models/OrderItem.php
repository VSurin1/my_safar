<?php

namespace common\models;

use yii\helpers\Json;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%order_item}}".
 *
 * @property int $id
 * @property int $order_id
 * @property string|BasketItem $class
 * @property string $data
 *
 * @property Order $order
 * @property BasketItem $model
 */
class OrderItem extends ActiveRecord
{
    /**
     * @var BasketItem|null
     */
    private $_model = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order_item}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['order_id', 'class', 'data'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['order_id'], 'integer'],
            [['data'], 'string'],
            [['class'], 'string', 'max' => 255],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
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
            'class' => 'Class',
            'data' => 'Data',
        ];
    }

    /**
     * Gets query for [[Order]].
     *
     * @return ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id'])->inverseOf('orderItems');
    }

    /**
     * @return BasketItem
     */
    public function getModel()
    {
        if (!$this->_model) {
            $this->_model = $this->class::loadFromOrder(Json::decode($this->data), $this->id);
        }
        return $this->_model;
    }
}
