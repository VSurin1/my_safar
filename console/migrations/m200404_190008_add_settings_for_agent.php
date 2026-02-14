<?php

use yii\db\Migration;

/**
 * Class m200404_190008_add_settings_for_agent
 */
class m200404_190008_add_settings_for_agent extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->settings->set('default_agent_percentage', '10', 'agent', 'integer');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        Yii::$app->settings->delete('default_agent_percentage', 'agent');
    }
}
