<?php

namespace common\models\chat;

use common\models\User;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "chat_guest".
 *
 * @property int $id
 * @property int|null $chat_department_id
 * @property string $user_guest_session_id
 * @property string $guest_name
 * @property string $guest_phone
 * @property int $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property ChatGuestMessage[] $userChatMessages
 * @property ChatGuestMessage[] $chatMessages
 * @property int $countChatMessages
 * @property int $countNewChatMessages
 * @property int $countUserNewChatMessages
 * @property int $countAdminNewChatMessages
 */
class ChatGuest extends \yii\db\ActiveRecord
{
    const SESSION_GUEST_NAME = 'chat_guest_name';
    const SESSION_GUEST_PHONE = 'chat_guest_phone';
    const SESSION_GUEST_ID = 'chat_guest_session_id';

    const STATUS_ACTIVE = 1;
    const STATUS_CLOSED = 2;

    private $guestInstance;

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
        return 'chat_guest';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['user_guest_session_id', 'guest_name', 'guest_phone'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['chat_department_id', 'status', 'created_at', 'updated_at'], 'integer'],
            [['user_guest_session_id'], 'string', 'max' => 30],
            [['guest_name', 'guest_phone'], 'string', 'max' => 50],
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
            'user_guest_session_id' => 'User Guest Session ID',
            'guest_name' => 'Guest Name',
            'guest_phone' => 'Guest Phone',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[getChatGuestMessages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserChatMessages()
    {
        return $this
            ->hasMany(ChatGuestMessage::className(), ['chat_guest_id' => 'id'])
            ->where(['{{%chat_guest_message}}.status' => [ChatGuestMessage::STATUS_NEW, ChatGuestMessage::STATUS_READ]]);
    }

    /**
     * Gets query for [[getChatGuestMessages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChatMessages()
    {
        return $this->hasMany(ChatGuestMessage::className(), ['chat_guest_id' => 'id']);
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
     * @return array|void|ChatGuest|null
     */
    public function getGuest()
    {
        $session = Yii::$app->session;

        if (
            $session->get(self::SESSION_GUEST_NAME)
            && $session->get(self::SESSION_GUEST_ID)
            && $session->get(self::SESSION_GUEST_PHONE)
        ) {
            if ($this->guestInstance) {
                return $this->guestInstance;
            }

            return self::find()->where(['user_guest_session_id' => $session->get(self::SESSION_GUEST_ID)])->one();
        }
    }

    public static function generateSessionId()
    {
        $result = '';
        for($i = 0; $i < 10; $i++) {
            $result .= chr(rand(65,90));
        }
        return $result . '_' . time();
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
        return $this->getChatMessages()
            ->where([
                'status' => [ChatGuestMessage::STATUS_NEW, ChatGuestMessage::STATUS_INIT_USER_MESSAGE],
                'is_guest' => ChatGuestMessage::TYPE_USER_GUEST
            ])
            ->count();
    }

    /**
     * Gets count admin new messages.
     *
     * @return bool|int|string|null
     */
    public function getCountAdminNewChatMessages()
    {
        return $this->getChatMessages()
            ->where([
                'status' => [ChatGuestMessage::STATUS_NEW],
                'is_guest' => ChatGuestMessage::TYPE_USER_MANAGER
            ])
            ->count();
    }


    /**
     * Gets count user new messages.
     *
     * @return bool|int|string|null
     */
    public function getCountUserNewChatMessages()
    {
        return $this->getChatMessages()
            ->where(['status' => [ChatGuestMessage::STATUS_NEW, ChatGuestMessage::STATUS_INIT_USER_MESSAGE], 'is_guest' => ChatGuestMessage::TYPE_USER_GUEST])
            ->count();
    }
}
