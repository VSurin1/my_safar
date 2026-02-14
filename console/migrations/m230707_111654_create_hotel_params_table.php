<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_params}}`.
 */
class m230707_111654_create_hotel_params_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_params}}', [
            'id' => $this->primaryKey(),
            'param_id' => $this->integer()->notNull(),
            'hotel_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_params}}');
    }
}
