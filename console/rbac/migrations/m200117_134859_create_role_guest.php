<?php

use yii2mod\rbac\migrations\Migration;

class m200117_134859_create_role_guest extends Migration
{
    public function safeUp()
    {
        $this->createRole('guest', 'Гость');
    }

    public function safeDown()
    {
        $this->removeRole('guest');
    }
}