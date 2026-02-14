<?php


namespace backend\models;


use yii\base\Model;

class AgentSettings extends Model
{
    public $default_agent_percentage;

    public function rules()
    {
        return [
            [['default_agent_percentage'], 'number', 'integerOnly' => true, 'max' => 100, 'min' => 0],
        ];
    }

    public function fields()
    {
        return ['default_agent_percentage'];
    }

    public function attributes()
    {
        return ['default_agent_percentage'];
    }

    public function attributeLabels()
    {
        return [
            'default_agent_percentage' => 'Процент для агента по умолчанию (при регистрации)',
        ];
    }
}