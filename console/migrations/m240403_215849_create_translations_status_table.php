<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%translations_status}}`.
 */
class m240403_215849_create_translations_status_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%translations_status}}', [
            'id' => $this->primaryKey(),
            'status' => "ENUM('translating', 'need_translate')",
            'table' => $this->string(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%translations_status}}');
    }
}
