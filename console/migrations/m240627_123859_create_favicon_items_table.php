<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%favicon_items}}`.
 */
class m240627_123859_create_favicon_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('favicon_items', [
            'id' => $this->primaryKey(),
            'favicon' => $this->string()->notNull(),
            'title' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('favicon_items');
    }
}
