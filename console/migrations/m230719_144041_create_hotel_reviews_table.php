<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_reviews}}`.
 */
class m230719_144041_create_hotel_reviews_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_reviews}}', [
            'id' => $this->primaryKey(),
            'client_name' => $this->string()->notNull(),
            'client_photo' => $this->string()->notNull(),
            'rate' => $this->integer()->notNull(),
            'desc' => $this->text()->notNull(),
            'hotel_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->null(),
            'updated_at' => $this->dateTime()->null(),

        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_reviews}}');
    }
}
