<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pa_auth_item_child}}`.
 */
class m240227_134559_create_pa_auth_item_child_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pa_auth_item_child}}', [
            'parent' => $this->string(64)->notNull(),
            'child' => $this->string(64)->notNull(),
            'PRIMARY KEY(parent, child)',
        ]);

        $this->addForeignKey('fk_pa_auth_item_child_parent', '{{%pa_auth_item_child}}', 'parent', '{{%pa_auth_item}}', 'name', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_pa_auth_item_child_child', '{{%pa_auth_item_child}}', 'child', '{{%pa_auth_item}}', 'name', 'CASCADE', 'CASCADE');

        $this->batchInsert('{{%pa_auth_item_child}}', ['parent', 'child'], [
            ['manager', 'user'],
            ['agent', 'user'],
            ['user', 'guest'],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_pa_auth_item_child_parent', '{{%pa_auth_item_child}}');
        $this->dropForeignKey('fk_pa_auth_item_child_child', '{{%pa_auth_item_child}}');

        $this->dropTable('{{%pa_auth_item_child}}');
    }
}
