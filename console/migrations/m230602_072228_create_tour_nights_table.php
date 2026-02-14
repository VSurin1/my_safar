<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tour_nights}}`.
 */
class m230602_072228_create_tour_nights_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tour_nights}}', [
            'id' => $this->primaryKey(),
            'count' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tour_nights}}');
    }
}
