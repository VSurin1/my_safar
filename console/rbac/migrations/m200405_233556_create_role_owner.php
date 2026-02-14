<?php

use yii2mod\rbac\migrations\Migration;

class m200405_233556_create_role_owner extends Migration
{
    public function safeUp()
    {
        $owner = $this->createRole('owner', 'Владелец');
        $this->addChild($owner, 'admin');
    }

    public function safeDown()
    {
        $this->removePermission('owner');
    }
}