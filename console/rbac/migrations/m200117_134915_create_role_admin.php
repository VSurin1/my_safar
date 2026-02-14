<?php

use yii2mod\rbac\migrations\Migration;

class m200117_134915_create_role_admin extends Migration
{
    public function safeUp()
    {
        $admin = $this->createRole('admin', 'Администратор');
        $this->addChild($admin, 'user');
    }

    public function safeDown()
    {
        $this->removePermission('admin');
    }
}