<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tour_core_mark}}`.
 */
class m240216_220624_create_tour_core_mark_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tour_core_mark}}', [
            'id' => $this->primaryKey(),
            'tour_core_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tour_core_mark}}');
    }
}
