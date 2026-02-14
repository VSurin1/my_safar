<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_order}}`.
 */
class m230727_202406_create_hotel_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_order}}', [
            'id' => $this->primaryKey(),
            'date_from' => $this->date()->notNull(),
            'date_to' => $this->date()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'first_name' => $this->string()->notNull(),
            'last_name' => $this->string()->notNull(),
            'middle_name' => $this->string()->notNull(),
            'phone_booking' => $this->string()->notNull(),
            'email_booking' => $this->string()->notNull(),
            'room_id' => $this->integer()->notNull(),
            'status' => $this->integer()->notNull()->defaultValue(2),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_order}}');
    }
}
