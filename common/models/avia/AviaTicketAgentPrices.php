<?php

namespace common\models\avia;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "avia_ticket_agent_prices".
 *
 * @property int $id
 * @property int $avia_ticket_id
 * @property int $avia_airline_id
 * @property float|null $value
 *
 * @property AviaAirline $aviaAirline
 * @property AviaTicket $aviaTicket
 */
class AviaTicketAgentPrices extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avia_ticket_agent_prices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_ticket_id', 'avia_airline_id'], 'required'],
            [['avia_ticket_id', 'avia_airline_id'], 'integer'],
            [['value'], 'number'],
            [['avia_airline_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaAirline::className(), 'targetAttribute' => ['avia_airline_id' => 'id']],
            [['avia_ticket_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaTicket::className(), 'targetAttribute' => ['avia_ticket_id' => 'id']],
            [['avia_ticket_id', 'avia_airline_id'], 'unique', 'targetAttribute' => ['avia_ticket_id', 'avia_airline_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'avia_airline_id' => 'Авиакомпания',
            'value' => 'Цена',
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
     * Gets query for [[AviaTicket]].
     *
     * @return ActiveQuery
     */
    public function getAviaTicket(): ActiveQuery
    {
        return $this->hasOne(AviaTicket::className(), ['id' => 'avia_ticket_id']);
    }
}
