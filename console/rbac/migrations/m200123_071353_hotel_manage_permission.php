<?php

use yii2mod\rbac\migrations\Migration;

class m200123_071353_hotel_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageHotel = $this->createPermission('manage-hotel', 'Управление отелями');
        $this->addChild('manager', $manageHotel);
    }

    public function safeDown()
    {
        $this->removePermission('manage-hotel');
    }
}