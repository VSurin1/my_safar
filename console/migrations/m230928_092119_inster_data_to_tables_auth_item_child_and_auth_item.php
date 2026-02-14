<?php

use yii\db\Migration;

/**
 * Class m230928_092119_inster_data_to_tables_auth_item_child_and_auth_item
 */
class m230928_092119_inster_data_to_tables_auth_item_child_and_auth_item extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('auth_item', [
            'name' => 'backend-blog',
            'type' => 2,
            'description' => 'Управление - блог',
            'rule_name' => null,
            'data' => null,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $this->insert('auth_item_child', [
            'parent' => 'admin',
            'child' => 'backend-blog',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('auth_item_child', [
            'parent' => 'admin',
            'child' => 'backend-blog',
        ]);

        $this->delete('auth_item', [
            'name' => 'backend-blog',
            'type' => 2,
            'description' => 'Управление - блог',
        ]);
    }

}
