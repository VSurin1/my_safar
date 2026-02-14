<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%site}}`.
 */
class m230722_110738_create__site__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%site}}', [
            'id' => $this->primaryKey(),
            'pa_user_id' => $this->integer()->notNull(),
            'template_id' => $this->integer()->notNull(),
            'name' => $this->string()->notNull(),
            'host_info' => $this->text()->notNull(),
            'dop_info' => $this->text(),
            'site' => $this->string()->notNull(),
            'status' => "ENUM('1', '2', '3', '4', '5') NOT NULL DEFAULT '1'",
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk_site_pa_user_id', '{{%site}}', 'pa_user_id', '{{%pa_user}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_site_template_id', '{{%site}}', 'template_id', '{{%site_template}}', 'id', 'RESTRICT', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%site}}');
    }
}
