<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%guides_items}}`.
 */
class m230801_084026_create_guides_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%guides_items}}', [
            'id' => $this->primaryKey(),
            'guide_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%guides_items}}');
    }
}
