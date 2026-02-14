<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%params}}`.
 */
class m230707_115851_create_params_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%params}}', [
            'id' => $this->primaryKey(),
            'param_category_id' => $this->integer()->notNull(),
            'icon' => $this->string(),
            'title' => $this->string()->notNull(),
            'key' => $this->string()->notNull(),
            'type' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%params}}');
    }
}
