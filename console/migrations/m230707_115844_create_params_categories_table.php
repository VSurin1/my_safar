<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%params_categories}}`.
 */
class m230707_115844_create_params_categories_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%params_categories}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'type' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%params_categories}}');
    }
}
