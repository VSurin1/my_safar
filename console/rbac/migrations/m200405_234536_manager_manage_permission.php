<?php

use yii2mod\rbac\migrations\Migration;

class m200405_234536_manager_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageManager = $this->createPermission('manage-manager', 'Управление менеджерами');
        $this->addChild('admin', $manageManager);
    }

    public function safeDown()
    {
        $this->removePermission('manage-manager');
    }
}