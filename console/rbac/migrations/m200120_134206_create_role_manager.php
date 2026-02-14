<?php

use yii2mod\rbac\migrations\Migration;

class m200120_134206_create_role_manager extends Migration
{
    public function safeUp()
    {
        $manager = $this->createRole('manager', 'Менеджер');
        $this->addChild($manager, 'user');
        $this->addChild('admin', $manager);
        $this->removeChild('admin', 'user');
    }

    public function safeDown()
    {
        $this->addChild('admin', 'user');
        $this->removeRole('manager');
    }
}