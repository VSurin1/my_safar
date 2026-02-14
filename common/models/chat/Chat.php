<?php

namespace common\models\chat;

use common\models\User;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "chat".
 *
 * @property int $id
 * @property int $chat_department_id
 * @property int $user_id
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property ChatDepartment $chatDepartment
 * @property User $user
 * @property int $count
 * @property int $countChatMessages
 * @property int $countNewChatMessages
 * @property int $countUserNewChatMessages
 * @property int $countAdminNewChatMessages
 * @property ChatMessage[] $chatMessages
 */
class Chat extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 1;
    const STATUS_CLOSED = 2;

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
        return 'chat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['chat_department_id', 'user_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['chat_department_id', 'user_id', 'created_at', 'updated_at', 'status'], 'integer'],
            [['chat_department_id'], 'exist', 'skipOnError' => true, 'targetClass' => ChatDepartment::className(), 'targetAttribute' => ['chat_department_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'chat_department_id' => 'Chat Department ID',
            'user_id' => 'User ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[ChatDepartment]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChatDepartment()
    {
        return $this->hasOne(ChatDepartment::className(), ['id' => 'chat_department_id']);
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

    /**
     * Gets query for [[ChatMessages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserChatMessages()
    {
        return $this
            ->hasMany(ChatMessage::className(), ['chat_id' => 'id'])
            ->where(['{{%chat_message}}.status' => [ChatMessage::STATUS_NEW, ChatMessage::STATUS_READ]]);
    }

    /**
     * Gets query for [[ChatMessages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChatMessages()
    {
        return $this->hasMany(ChatMessage::className(), ['chat_id' => 'id']);
    }

    /**
     * Gets count messages.
     *
     * @return bool|int|string|null
     */
    public function getCountChatMessages()
    {
        return $this->getChatMessages()->count();
    }

    /**
     * Gets count new messages.
     *
     * @return bool|int|string|null
     */
    public function getCountNewChatMessages()
    {
        return $this->getChatMessages()->where(['status' => [ChatMessage::STATUS_NEW, ChatMessage::STATUS_INIT_USER_MESSAGE]])->count();
    }

    /**
     * Gets count user new messages.
     *
     * @return bool|int|string|null
     */
    public function getCountUserNewChatMessages()
    {
        $staff = User::getStaffIds();

        return $this->getChatMessages()
            ->where(['status' => [ChatMessage::STATUS_NEW, ChatMessage::STATUS_INIT_USER_MESSAGE]])
            ->andWhere(['not', ['creator_id' => $staff]])
            ->count();
    }

    /**
     * Gets count user new messages.
     *
     * @return bool|int|string|null
     */
    public function getCountAdminNewChatMessages()
    {
        $staff = User::getStaffIds();

        return $this->getChatMessages()
            ->where(['status' => [ChatMessage::STATUS_NEW, ChatMessage::STATUS_INIT_USER_MESSAGE]])
            ->andWhere(['creator_id' => $staff])
            ->count();
    }

    /**
     * Get count active chat
     *
     * @return bool|int|string|null
     */
    public function getCount()
    {
        return self::find()->where(['user_id' => $this->user->id])->count();
    }
}
