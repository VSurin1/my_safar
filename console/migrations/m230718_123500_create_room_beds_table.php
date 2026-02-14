<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_beds}}`.
 */
class m230718_123500_create_room_beds_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_beds}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'bed_id' => $this->integer()->notNull(),
            'capacity' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_beds}}');
    }
}
