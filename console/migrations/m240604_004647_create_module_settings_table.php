<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%module_settings}}`.
 */
class m240604_004647_create_module_settings_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%module_settings}}', [
            'id' => $this->primaryKey(),
            'module_id' => $this->integer()->notNull(),
            'key' => $this->string()->notNull(),
            'value' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%module_settings}}');
    }
}
