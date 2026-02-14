<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%slider_items}}`.
 */
class m230926_184809_create_slider_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%slider_items}}', [
            'id' => $this->primaryKey(),
            'img' => $this->string()->notNull(),
            'link' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%slider_items}}');
    }
}
