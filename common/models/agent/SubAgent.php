<?php

namespace common\models\agent;

use common\models\User;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%sub_agent}}".
 *
 * @property int $id
 * @property int $agent_id
 * @property int $sub_agent_id
 *
 * @property User $agent
 * @property User $subAgent
 */
class SubAgent extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%sub_agent}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['agent_id', 'sub_agent_id'], 'required'],
            [['agent_id', 'sub_agent_id'], 'integer'],
            [['agent_id', 'sub_agent_id'], 'unique', 'targetAttribute' => ['agent_id', 'sub_agent_id']],
            [['agent_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['agent_id' => 'id']],
            [['sub_agent_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['sub_agent_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'agent_id' => 'Agent ID',
            'sub_agent_id' => 'Sub Agent ID',
        ];
    }

    /**
     * Gets query for [[Agent]].
     *
     * @return ActiveQuery
     */
    public function getAgent(): ActiveQuery
    {
        return $this->hasOne(User::className(), ['id' => 'agent_id']);
    }

    /**
     * Gets query for [[SubAgent]].
     *
     * @return ActiveQuery
     */
    public function getSubAgent(): ActiveQuery
    {
        return $this->hasOne(User::className(), ['id' => 'sub_agent_id']);
    }
}
