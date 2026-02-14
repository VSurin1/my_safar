<?php

use yii2mod\rbac\migrations\Migration;

class m200120_112850_airport_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageAirport = $this->createPermission('manage-airport', 'Управление аэропортами');
        $this->addChild('admin', $manageAirport);
    }

    public function safeDown()
    {
        $this->removePermission('manage-airport');
    }
}