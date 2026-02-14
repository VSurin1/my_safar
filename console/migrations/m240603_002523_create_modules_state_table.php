<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%modules_state}}`.
 */
class m240603_002523_create_modules_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%modules_state}}', [
            'id' => $this->primaryKey(),
            'module_id' => $this->integer()->notNull(),
            'state' => $this->string()->notNull(),
        ]);

        $this->createIndex(
            'idx-modules_state-module_id',
            '{{%modules_state}}',
            'module_id',
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%modules_state}}');
    }
}
