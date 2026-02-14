<?php

use yii2mod\rbac\migrations\Migration;

class m200220_151132_manage_order_permission extends Migration
{
    public function safeUp()
    {
        $manageStation = $this->createPermission('manage-order', 'Управление заказами');
        $this->addChild('manager', $manageStation);
    }

    public function safeDown()
    {
        $this->removePermission('manage-order');
    }
}