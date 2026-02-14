<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "order_note".
 *
 * @property int $id
 * @property int $order_id
 * @property string $note
 */
class OrderNote extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_note';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id'], 'integer'],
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
            'order_id' => 'Order ID',
            'note' => 'Примечание',
        ];
    }
}
