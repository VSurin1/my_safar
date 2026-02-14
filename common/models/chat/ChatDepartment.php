<?php

namespace common\models\chat;

use common\behaviors\translator\TranslateChatGtpBehavior;
use common\models\User;
use common\models\UserDetail;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "chat_department".
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property int $manager_id
 *
 * @property Chat[] $chats
 * @property ChatGuest[] $chatsGuest
 * @property int $chatCount
 * @property User $manager
 * @property int $countUserNewChatMessage
 */
class ChatDepartment extends \yii\db\ActiveRecord
{
    const TYPE_FOLDER = 1;
    const TYPE_TRASH = 2;

    const FOLDER_TRASH_ID = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'chat_department';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'manager_id'], 'required', 'message' => 'Значение не может быть пустым'],
            [['manager_id'], 'integer'],
            ['type', 'in', 'range' => [self::TYPE_FOLDER, self::TYPE_TRASH]],
            [['name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'type' => 'Тип отдела',
            'manager_id' => 'Менеджер',
        ];
    }

    public function beforeDelete()
    {
        if ($this->type == self::TYPE_TRASH) {
            throw new \Exception('Удалить корзину можно только через БД');
        }

        return parent::beforeDelete();
    }

    /**
     * Gets query for [[Chats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChats()
    {
        return $this->hasMany(Chat::className(), ['chat_department_id' => 'id'])
            ->where(['{{%chat}}.status' => Chat::STATUS_ACTIVE]);
    }

    /**
     * Gets query for [[Chats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChatsGuest()
    {
        return $this->hasMany(ChatGuest::className(), ['chat_department_id' => 'id'])
            ->where(['{{%chat_guest}}.status' => ChatGuest::STATUS_ACTIVE]);
    }

    /**
     * Gets chats count.
     *
     * @return bool|int|string|null
     */
    public function getChatCount()
    {
        $result = $this->getChats()->innerJoinWith(['chatMessages'], false)->groupBy('id')->count();
        $result += $this->getChatsGuest()->innerJoinWith(['chatMessages'], false)->groupBy('id')->count();

        return $result;
    }

    /**
     * Gets count new message
     *
     * @return bool|int|string|null
     */
    public function getCountNewMessage()
    {
        $result = 0;
        foreach ($this->chats as $chat) {
            $result += $chat->countNewChatMessages;
        }

        foreach ($this->chatsGuest as $chat) {
            $result += $chat->countNewChatMessages;
        }

        return $result;
    }

    /**
     * Gets count user new message
     *
     * @return bool|int|string|null
     */
    public function getCountUserNewChatMessage()
    {
        $result = 0;
        foreach ($this->chats as $chat) {
            $result += $chat->countUserNewChatMessages;
        }

        foreach ($this->chatsGuest as $chat) {
            $result += $chat->countUserNewChatMessages;
        }

        return $result;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getManager()
    {
        return $this->hasOne(User::class, ['id' => 'manager_id']);
    }

    /**
     * @return array
     */
    public static function getManagersArrayForDropdown()
    {
        $users = UserDetail::find()
            ->select(['full_name', 'user_detail.id', 'auth_assignment.item_name'])
            ->leftJoin('auth_assignment', 'auth_assignment.user_id = user_detail.user_id')
            ->where(['auth_assignment.item_name' => ['manager', 'owner', 'admin']])
            ->indexBy('id')
            ->asArray()
            ->all();

        return ArrayHelper::getColumn($users, 'full_name');
    }
}
