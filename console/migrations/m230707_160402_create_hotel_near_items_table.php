<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_near_items}}`.
 */
class m230707_160402_create_hotel_near_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_near_items}}', [
            'id' => $this->primaryKey(),
            'near_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_near_items}}');
    }
}
