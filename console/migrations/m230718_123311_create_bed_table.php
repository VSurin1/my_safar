<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%beds}}`.
 */
class m230718_123311_create_bed_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%beds}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'icon' => $this->string(255)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%beds}}');
    }
}
