<?php

use yii2mod\rbac\migrations\Migration;

class m200405_233629_user_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageUser = $this->createPermission('manage-user', 'Управление пользователями');
        $this->addChild('manager', $manageUser);
    }

    public function safeDown()
    {
        $this->removePermission('manage-user');
    }
}