<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%agent_contact}}".
 *
 * @property int $id
 * @property int $user_id
 * @property int $city_id
 * @property string $legal_name
 * @property string $inn
 *
 * @property City $city
 * @property User $user
 */
class AgentContact extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%agent_contact}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['city_id', 'legal_name', 'inn'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['city_id'], 'integer'],
            [['legal_name', 'inn'], 'string', 'max' => 255],
            [['legal_name'], 'unique'],
            [['city_id'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'city_id' => 'Город',
            'legal_name' => 'Юридическое название',
            'inn' => 'ИНН',
        ];
    }

    /**
     * Gets query for [[City]].
     *
     * @return ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::class, ['id' => 'city_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id'])->inverseOf('agentContact');
    }
}
