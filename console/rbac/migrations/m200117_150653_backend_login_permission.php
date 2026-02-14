<?php

use yii2mod\rbac\migrations\Migration;

class m200117_150653_backend_login_permission extends Migration
{
    public function safeUp()
    {
        $backendLogin = $this->createPermission('backend-login', 'Вход в админ панель');
        $this->addChild('admin', $backendLogin);
    }

    public function safeDown()
    {
        $this->removePermission('backend-login');
    }
}