<?php

use yii2mod\rbac\migrations\Migration;

class m200316_133355_manage_settings_permission extends Migration
{
    public function safeUp()
    {
        $manageStation = $this->createPermission('manage-settings', 'Управление настройками');
        $this->addChild('developer', $manageStation);
    }

    public function safeDown()
    {
        $this->removePermission('manage-settings');
    }
}