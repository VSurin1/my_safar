<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%agent_general_information}}".
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $full_name_head
 * @property string $legal_address
 * @property string $economic_activities_code
 * @property string|null $site
 * @property string $ogrn
 * @property string $registry_number
 * @property string $agent_percentage
 * @property float $balance
 *
 * @property User $user
 */
class AgentGeneralInformation extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%agent_general_information}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['name', 'full_name_head', 'legal_address'],
                'required',
                'message' => 'Значение не может быть пустым',
            ],
            [['name', 'full_name_head', 'legal_address', 'economic_activities_code', 'site', 'ogrn', 'registry_number'], 'string', 'max' => 255],
            [['name'], 'unique'],
            ['site', 'url', 'defaultScheme' => 'http', 'enableIDN' => true],
            [['agent_percentage'], 'number', 'integerOnly' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Название',
            'full_name_head' => 'ФИО руководителя',
            'legal_address' => 'Юридический адрес',
            'economic_activities_code' => 'Код по ОКВЭД',
            'site' => 'Сайт',
            'ogrn' => 'ОГРН',
            'registry_number' => 'Реестровый номер',
            'agent_percentage' => 'Процент агента',
            'balance' => 'Баланс агента',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id'])->inverseOf('agentGeneralInformation');
    }
}
