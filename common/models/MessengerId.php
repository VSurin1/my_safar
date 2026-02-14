<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "messenger_ids".
 *
 * @property int $id
 * @property string $phone_number
 * @property string|null $messenger_id
 * @property string $messenger_type
 * @property string $created_at
 */
class MessengerId extends ActiveRecord
{
    public const TYPE_TELEGRAM = 'telegram';
    public const TYPE_WHATSAPP = 'whatsapp';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'messenger_ids';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone_number', 'messenger_type'], 'required'],
            [['created_at'], 'safe'],
            [['phone_number', 'messenger_id'], 'string', 'max' => 100],
            [['messenger_type'], 'string'],
            [['messenger_type'], 'in', 'range' => [
                self::TYPE_TELEGRAM,
                self::TYPE_WHATSAPP,
            ]],
            [['messenger_id', 'messenger_type'], 'unique', 'targetAttribute' => ['messenger_id', 'messenger_type'], 'message' => 'Это сочетание Messenger ID и типа уже существует.'],
        ];
    }

    /**
     * Возвращает массив всех доступных типов мессенджеров
     * @return array
     */
    public static function getMessengerTypes(): array
    {
        return [
            self::TYPE_TELEGRAM,
            self::TYPE_WHATSAPP,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'phone_number' => 'Phone Number',
            'messenger_id' => 'Messenger ID',
            'messenger_type' => 'Messenger Type',
            'created_at' => 'Created At',
        ];
    }
}
