<?php

use yii\db\Migration;
use common\models\RBAC;

/**
 * Class m231003_101756_insert_data_to_auth_item_table
 */
class m231003_101756_insert_data_to_auth_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('auth_item', [
            'name' => RBAC::ROLE_WRITER,
            'type' => 1,
            'description' => 'Копирайтер',
            'rule_name' => null,
            'data' => null,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $this->insert('auth_item_child', [
            'parent' => RBAC::ROLE_WRITER,
            'child' => RBAC::PERMISSION_BACKEND_LOGIN,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('auth_item_child', [
            'parent' => RBAC::ROLE_WRITER,
            'child' => RBAC::PERMISSION_BACKEND_LOGIN,
        ]);

        $this->delete('auth_item', [
            'name' => RBAC::ROLE_WRITER,
            'type' => 1,
        ]);
    }

}
