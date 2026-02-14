<?php

namespace common\models\chat;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "chat_guest_message".
 *
 * @property int $id
 * @property int $chat_guest_id
 * @property string $message
 * @property int $is_guest
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property ChatGuest $chatGuest
 */
class ChatGuestMessage extends \yii\db\ActiveRecord
{
    const TYPE_USER_GUEST = 0;
    const TYPE_USER_MANAGER = 1;
    const STATUS_NEW = 1;
    const STATUS_READ = 2;

    const STATUS_INIT_USER_MESSAGE = 3;

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'chat_guest_message';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['chat_guest_id', 'message'], 'required', 'message' => 'Значение не может быть пустым'],
            [['chat_guest_id', 'is_guest', 'status', 'created_at', 'updated_at'], 'integer'],
            [['message'], 'string'],
            [['chat_guest_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatGuest::className(), 'targetAttribute' => ['chat_guest_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'chat_guest_id' => 'Chat Guest ID',
            'message' => 'Message',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[ChatGuest]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChatGuest()
    {
        return $this->hasOne(ChatGuest::className(), ['id' => 'chat_guest_id']);
    }

    /**
     * Gets time add
     *
     * @return String
     */
    public function getTimeAdd()
    {
        return Yii::$app->formatter->asDate($this->created_at, 'php:d.m.y, h:i');
    }
}
