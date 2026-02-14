<?php

use yii2mod\rbac\migrations\Migration;

class m200120_141048_plane_flight_manage_permission extends Migration
{
    public function safeUp()
    {
        $managePlaneFlight = $this->createPermission('manage-plane-flight', 'Управление рейсами самолетов');
        $this->addChild('manager', $managePlaneFlight);
    }

    public function safeDown()
    {
        $this->removePermission('manage-plane-flight');
    }
}