<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%excursion_days_range_repeat}}`.
 */
class m230616_111953_create_excursion_days_range_repeat_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%excursion_days_range_repeat}}', [
            'id' => $this->primaryKey(),
            'excursion_id' => $this->integer()->notNull(),
            'date_from' => $this->dateTime()->null(),
            'date_to' => $this->dateTime()->null(),
            'price' => $this->float()->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP')
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%excursion_days_range_repeat}}');
    }
}
