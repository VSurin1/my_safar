<?php

use yii\db\Migration;

/**
 * Class m200427_150643_add_agent_percentage_column_2_order
 */
class m200427_150643_add_agent_percentage_column_2_order extends Migration
{
    private static $tableName = '{{%order}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'agent_percentage', $this->smallInteger()->after('rate'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'agent_percentage');
    }
}
