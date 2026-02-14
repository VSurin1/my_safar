<?php

namespace common\models\avia;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%avia_luggages}}".
 *
 * @property int $id
 * @property int|null $avia_ticket_id
 * @property string $type
 * @property float $price
 * @property float $weight
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 */
class AviaLuggage extends ActiveRecord
{
    const TYPE_HAND = 'hand';
    const TYPE_LUGGAGE = 'luggage';
    const TYPE_OVERSIZE = 'oversize';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%avia_luggages}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_ticket_id'], 'integer'],
            [['weight'], 'number'],
            [['type'], 'string'],
            [['price', 'weight'], 'number'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['avia_ticket_id', 'type'], 'unique', 'targetAttribute' => ['avia_ticket_id', 'type']],
            [['avia_ticket_id'], 'exist', 'skipOnError' => true, 'targetClass' => AviaTicket::className(), 'targetAttribute' => ['avia_ticket_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'type' => 'Тип',
            'weight' => 'Вес багажа',
            'price' => 'Цена багажа',
        ];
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

