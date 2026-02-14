<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii;

/**
 * This is the model class for table "order_customer".
 *
 * @property int $id
 * @property int $order_id
 * @property string $full_name
 * @property string $phone
 * @property string $email
 */
class OrderCustomer extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_customer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['full_name'], 'required', 'message' => Yii::t('app', 'Укажите ФИО')],
            [['phone'], 'required', 'message' => Yii::t('app', 'Укажите номер телефона')],
            [['email'], 'required', 'message' => Yii::t('app', 'Укажите почту')],
            [['order_id'], 'required', 'message' => Yii::t('app', 'Значение не может быть пустым')],
            [['order_id'], 'integer'],
            [['full_name'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 50],
            [['email'], 'email', 'message' => Yii::t('app','Значение «E-mail» не является правильным email адресом.')],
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
            'full_name' => 'ФИО',
            'phone' => 'Телефон',
            'email' => 'E-Mail',
        ];
    }
}
