<?php

use yii2mod\rbac\migrations\Migration;

class m200117_134920_create_role_developer extends Migration
{
    public function safeUp()
    {
        $dev = $this->createRole('developer', 'Разработчик');
        $this->addChild($dev, 'admin');
    }

    public function safeDown()
    {
        $this->removeRole('developer');
    }
}