<?php

namespace common\models\agent;

use common\models\User;
use common\models\avia\AviaAirline;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "agent_bonus_for_avia_company".
 *
 * @property int $id
 * @property int $user_id
 * @property float|null $price
 * @property int $avia_airline_id
 *
 * @property AviaAirline $aviaAirline
 * @property User $user
 */
class AgentBonusForAviaCompany extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agent_bonus_for_avia_company';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'avia_airline_id'], 'required'],
            [['user_id', 'avia_airline_id'], 'integer'],
            [['price'], 'number'],
            [['avia_airline_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaAirline::className(), 'targetAttribute' => ['avia_airline_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'price' => 'Цена',
            'avia_airline_id' => 'Авиакомпания',
        ];
    }

    /**
     * Gets query for [[AviaAirline]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAviaAirline()
    {
        return $this->hasOne(AviaAirline::className(), ['id' => 'avia_airline_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
