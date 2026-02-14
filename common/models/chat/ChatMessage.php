<?php

namespace common\models\chat;

use Yii;
use common\models\User;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "chat_message".
 *
 * @property int $id
 * @property int $chat_id
 * @property int $creator_id
 * @property string $message
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Chat $chat
 * @property User $manager
 * @property string $timeAdd
 */
class ChatMessage extends \yii\db\ActiveRecord
{
    const STATUS_NEW = 1;
    const STATUS_READ = 2;

    const STATUS_INIT_USER_MESSAGE = 3;

    const STATUS_INIT_USER_MESSAGE_READ = 4;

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
        return 'chat_message';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['chat_id', 'creator_id', 'message'], 'required', 'message' => 'Значение не может быть пустым'],
            [['chat_id', 'creator_id', 'status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['message'], 'string'],
            [['chat_id'], 'exist', 'skipOnError' => true, 'targetClass' => Chat::className(), 'targetAttribute' => ['chat_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'chat_id' => 'Chat ID',
            'creator_id' => 'Creator ID',
            'message' => 'Message',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Chat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChat()
    {
        return $this->hasOne(Chat::className(), ['id' => 'chat_id']);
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

    /**
     * Get count chat message
     *
     * @return bool|int|string|null
     */
    public function getCount()
    {
        return self::find()->where(['user_id' => $this->chat->user->id])->count();
    }
}
