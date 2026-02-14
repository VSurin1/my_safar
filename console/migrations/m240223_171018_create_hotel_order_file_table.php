<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_order_file}}`.
 */
class m240223_171018_create_hotel_order_file_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_order_file}}', [
            'id' => $this->primaryKey(),
            'hotel_order_id' => $this->integer()->notNull(),
            'file' => $this->string()->notNull(),
            'title' => $this->string()->notNull(),
            'desc' => $this->string()->notNull()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_order_file}}');
    }
}
