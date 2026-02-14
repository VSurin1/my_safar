<?php

use yii2mod\rbac\migrations\Migration;

class m200406_061828_update_manager_tree extends Migration
{
    public function safeUp()
    {
        $this->removeChild('manager', 'user');
        $this->addChild('manager', 'agent');
    }

    public function safeDown()
    {
        $this->addChild('manager', 'user');
        $this->removeChild('manager', 'agent');
    }
}