<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_about_params}}`.
 */
class m230711_094531_create_room_about_params_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_about_params}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'param_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_about_params}}');
    }
}
