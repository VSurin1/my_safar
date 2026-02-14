<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%excursion_days_range}}`.
 */
class m230616_072507_create_excursion_days_range_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%excursion_days_range}}', [
            'id' => $this->primaryKey(),
            'excursion_id' => $this->integer()->notNull(),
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
        $this->dropTable('{{%excursion_days_range}}');
    }
}
