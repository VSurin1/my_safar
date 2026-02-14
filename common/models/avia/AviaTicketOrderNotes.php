<?php

namespace common\models\avia;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "avia_ticket_order_notes".
 *
 * @property int $id
 * @property int $avia_ticket_order_id
 * @property string $note
 */
class AviaTicketOrderNotes extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avia_ticket_order_notes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['avia_ticket_order_id'], 'integer'],
            [['note'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'avia_ticket_order_id' => 'Avia Ticket Order ID',
            'note' => 'Примечание',
        ];
    }
}
