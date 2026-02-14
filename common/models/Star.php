<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "star".
 *
 * @property int $id
 * @property int $sletat_id
 * @property string $name
 */
class Star extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'star';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sletat_id', 'name'], 'required', 'message' => 'Значение не может быть пустым'],
            [['sletat_id'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sletat_id' => 'Sletat ID',
            'name' => 'Name',
        ];
    }
}
