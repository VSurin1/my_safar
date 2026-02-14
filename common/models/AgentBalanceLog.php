<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "{{%agent_balance_log}}".
 *
 * @property int $id
 * @property int $user_id
 * @property int $type
 * @property float $change
 * @property string|null $created_at
 * @property string|null $comment
 * @property-read  string $typeAsString
 *
 * @property User $user
 */
class AgentBalanceLog extends ActiveRecord
{
    const TYPE_ENROLLMENT = 1;
    const TYPE_WRITE_OFF = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%agent_balance_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['user_id', 'type', 'change'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['user_id', 'type'], 'integer'],
            [['change'], 'number'],
            [['created_at'], 'safe'],
            [['comment'], 'string'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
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
            'type' => 'Тип',
            'typeAsString' => 'Тип',
            'change' => 'Сумма',
            'created_at' => 'Дата',
            'comment' => 'Комментарий',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public static function getTypes()
    {
        return [
            self::TYPE_ENROLLMENT => 'Зачисление',
            self::TYPE_WRITE_OFF => 'Списание',
        ];
    }

    public function getTypeAsString()
    {
        return self::getTypes()[$this->type];
    }
}
