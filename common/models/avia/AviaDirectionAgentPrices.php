<?php

namespace common\models\avia;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "avia_direction_agent_prices".
 *
 * @property int $id
 * @property int $avia_direction_id
 * @property int $avia_airline_id
 * @property float|null $value
 *
 * @property AviaAirline $aviaAirline
 * @property AviaDirection $aviaDirection
 */
class AviaDirectionAgentPrices extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avia_direction_agent_prices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_direction_id', 'avia_airline_id'], 'required'],
            [['avia_direction_id', 'avia_airline_id'], 'integer'],
            [['value'], 'number'],
            [['avia_airline_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaAirline::className(), 'targetAttribute' => ['avia_airline_id' => 'id']],
            [['avia_direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaDirection::className(), 'targetAttribute' => ['avia_direction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'value' => 'Цена',
            'avia_airline_id' => 'Авиакомпания',
        ];
    }

    /**
     * Gets query for [[AviaAirline]].
     *
     * @return ActiveQuery
     */
    public function getAviaAirline(): ActiveQuery
    {
        return $this->hasOne(AviaAirline::className(), ['id' => 'avia_airline_id']);
    }

    /**
     * Gets query for [[AviaDirection]].
     *
     * @return ActiveQuery
     */
    public function getAviaDirection(): ActiveQuery
    {
        return $this->hasOne(AviaDirection::className(), ['id' => 'avia_direction_id']);
    }
}
