<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pa_auth_assignment}}`.
 */
class m240227_134615_create_pa_auth_assignment_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pa_auth_assignment}}', [
            'item_name' => $this->string(64)->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
            'PRIMARY KEY(item_name, user_id)',
        ]);

        $this->addForeignKey('fk_pa_auth_assignment_item', '{{%pa_auth_assignment}}', 'item_name', '{{%pa_auth_item}}', 'name', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_pa_auth_assignment_user', '{{%pa_auth_assignment}}', 'user_id', '{{%pa_user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_pa_auth_assignment_item', '{{%pa_auth_assignment}}');

        $this->dropTable('{{%pa_auth_assignment}}');
    }
}
