<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%messages}}`.
 */
class m230801_160835_add_status_column_to_messages_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $table = '{{%messages}}';

        // Add the 'status' column with type TINYINT(1) and default value 1
        $this->addColumn($table, 'status', $this->tinyInteger(1)->defaultValue(1));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $table = '{{%messages}}';

        // Drop the 'status' column
        $this->dropColumn($table, 'status');
    }
}
