<?php

use yii2mod\rbac\migrations\Migration;

class m200131_094306_station_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageStation = $this->createPermission('manage-station', 'Управление вокзалами');
        $this->addChild('manager', $manageStation);
    }

    public function safeDown()
    {
        $this->removePermission('manage-station');
    }
}