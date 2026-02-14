<?php

use yii2mod\rbac\migrations\Migration;

class m200405_234924_move_backend_login_permission_2_manager extends Migration
{
    public function safeUp()
    {
        $this->removeChild('admin', 'backend-login');
        $this->addChild('manager', 'backend-login');
    }

    public function safeDown()
    {
        $this->addChild('admin', 'backend-login');
        $this->removeChild('manager', 'backend-login');
    }
}