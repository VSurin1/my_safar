<?php

namespace common\models;

use common\models\user\UserNotice;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "messages".
 *
 * @property int $id
 * @property int $user_id
 * @property int $manager_id
 * @property int $current_manager_id
 * @property int $author_id
 * @property string $text
 * @property int $created_at
 * @property int $updated_at
 *
 * @property UserDetail $userDetail
 * @property UserDetail $managerDetail
 */
class Messages extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%messages}}';
    }

    /**
     * After record is saved
     *
     * @param $insert
     * @param $changedAttributes
     *
     * @return void
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            if ($this->author_id === $this->user_id) {
                UserNotice::newUserMessage($this->user_id, $this->id);
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['user_id', 'text', 'created_at', 'updated_at'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['user_id', 'manager_id', 'current_manager_id', 'created_at', 'updated_at'], 'integer'],
            [['text'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'manager_id' => 'Manager ID',
            'current_manager_id' => 'Current Manager ID',
            'text' => 'Сообщение',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[UserDetail]].
     *
     * @return ActiveQuery
     */
    public function getUserDetail()
    {
        return $this->hasOne(UserDetail::class, ['user_id' => 'author_id']);
    }

    /**
     * Gets query for [[ManagerDetail]].
     *
     * @return ActiveQuery
     */
    public function getManagerDetail()
    {
        return $this->hasOne(UserDetail::class, ['user_id' => 'manager_id']);
    }
}
