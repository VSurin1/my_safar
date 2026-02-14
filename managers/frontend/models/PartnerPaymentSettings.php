<?php

namespace managers\frontend\models;

/**
 * This is the model class for table "pa_agent_payment_settings".
 *
 * @property int $id
 * @property string $slug
 * @property int $type
 * @property int $value
 */
class PartnerPaymentSettings extends \yii\db\ActiveRecord
{
    const TYPE_FIX = 1;
    const TYPE_PERCENT = 2;
    const TYPE_WIDGET = 3;

    const SLUG_PAYMENT_PARTNER = 'payment_partner';
    const SLUG_PAYMENT_WIDGET = 'payment_partner_widget';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%pa_partner_payment_settings}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['slug', 'type', 'value'],
                'required',
                'message' => 'Введите значение'
            ],
            [['type', 'value'], 'integer'],
            [['slug'], 'string', 'max' => 50],
            [['slug'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'slug' => 'Slug',
            'type' => 'Type',
            'value' => 'Value',
        ];
    }

    public static function getCommission($amount)
    {
        $model = self::findOne(['slug' => self::SLUG_PAYMENT_PARTNER]);

        if ($model->type == self::TYPE_FIX) {
            return $model->value;
        }

        return $amount * ($model->value / 100);
    }
}
