<?php

use yii\db\Migration;
use common\models\RBAC;

/**
 * Class m231017_113100_insert_data_to_auth_item_table
 */
class m231017_113100_insert_data_to_auth_item_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('auth_item', [
            'name' => RBAC::ROLE_SUB_AGENT,
            'type' => 1,
            'description' => 'Субагент',
            'rule_name' => null,
            'data' => null,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('auth_item', [
            'name' => RBAC::ROLE_SUB_AGENT,
            'type' => 1,
        ]);
    }

}
