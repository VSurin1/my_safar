<?php

namespace partners\frontend\models;

use partners\frontend\models\User;

/**
 * This is the model class for table "pa_agent_payment_settings".
 *
 * @property int $id
 * @property int $partner_id
 * @property int $type
 * @property int $value
 *
 * @property User $partner
 */
class AgentPaymentSettings extends \yii\db\ActiveRecord
{
    const TYPE_FIX = 1;
    const TYPE_PERCENT = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%pa_agent_payment_settings}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['partner_id', 'type', 'value'],
                'required',
                'message' => '{attribute} не может быть пустым'
            ],
            [['partner_id', 'type', 'value'], 'integer'],
            [['partner_id'], 'unique'],
            [['partner_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['partner_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'partner_id' => 'Partner ID',
            'type' => 'Type',
            'value' => 'Value',
        ];
    }

    /**
     * Gets query for [[Partner]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPartner()
    {
        return $this->hasOne(User::className(), ['id' => 'partner_id']);
    }
}
