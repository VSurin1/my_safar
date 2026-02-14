<?php

use yii2mod\rbac\migrations\Migration;

class m200120_095857_city_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageCountry = $this->createPermission('manage-city', 'Управление городами');
        $this->addChild('admin', $manageCountry);
    }

    public function safeDown()
    {
        $this->removePermission('manage-city');
    }
}