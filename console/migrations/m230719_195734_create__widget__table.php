<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%widget}}`.
 */
class m230719_195734_create__widget__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%widget}}', [
            'id' => $this->primaryKey(),
            'pa_user_id' => $this->integer()->notNull(),
            'name' => $this->string()->notNull(),
            'site' => $this->string()->notNull(),
            'status' => "ENUM('1', '2', '3', '4', '5') NOT NULL DEFAULT '1'",
            'type' => "ENUM('1', '2', '3', '4', '5', '6') NOT NULL",
            'code'  => $this->text()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk_widget_pa_user_id', '{{%widget}}', 'pa_user_id', '{{%pa_user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%widget}}');
    }
}
