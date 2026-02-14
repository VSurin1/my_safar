<?php

use yii2mod\rbac\migrations\Migration;

class m200117_134914_create_role_user extends Migration
{
    public function safeUp()
    {
        $user = $this->createRole('user', 'Пользователь');
        $this->addChild($user, 'guest');
    }

    public function safeDown()
    {
        $this->removeRole('user');
    }
}