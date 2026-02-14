<?php

use yii\db\Migration;

/**
 * Class m250712_132311_alert_column_agent_contact_table
 */
class m250712_132311_alert_column_agent_contact_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('agent_contact', 'inn', $this->string(255)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

    }

}
