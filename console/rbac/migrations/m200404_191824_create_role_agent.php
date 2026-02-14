<?php

use yii2mod\rbac\migrations\Migration;

class m200404_191824_create_role_agent extends Migration
{
    public function safeUp()
    {
        $agent = $this->createRole('agent', 'Агент');
        $this->addChild($agent, 'user');
    }

    public function safeDown()
    {
        $this->removePermission('agent');
    }
}