<?php

use yii2mod\rbac\migrations\Migration;

class m200120_095848_country_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageCountry = $this->createPermission('manage-country', 'Управление странами');
        $this->addChild('admin', $manageCountry);
    }

    public function safeDown()
    {
        $this->removePermission('manage-country');
    }
}