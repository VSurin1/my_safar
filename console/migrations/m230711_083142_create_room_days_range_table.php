<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_days_range}}`.
 */
class m230711_083142_create_room_days_range_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_days_range}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'date_from' => $this->dateTime()->null(),
            'date_to' => $this->dateTime()->null(),
            'price' => $this->float()->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_days_range}}');
    }
}
