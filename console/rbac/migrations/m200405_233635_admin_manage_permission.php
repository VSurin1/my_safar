<?php

use yii2mod\rbac\migrations\Migration;

class m200405_233635_admin_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageAdmin = $this->createPermission('manage-admin', 'Управление администраторами');
        $this->addChild('owner', $manageAdmin);
        $this->addChild('developer', $manageAdmin);
    }

    public function safeDown()
    {
        $this->removePermission('manage-admin');
    }
}