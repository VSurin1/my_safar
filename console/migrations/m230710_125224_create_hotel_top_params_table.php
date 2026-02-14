<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_top_params}}`.
 */
class m230710_125224_create_hotel_top_params_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_top_params}}', [
            'id' => $this->primaryKey(),
            'hotel_id' => $this->integer()->notNull(),
            'param_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_top_params}}');
    }
}
