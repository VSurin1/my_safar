<?php

use yii2mod\rbac\migrations\Migration;

class m200316_135921_manage_visa_permission extends Migration
{
    public function safeUp()
    {
        $manageStation = $this->createPermission('manage-visa', 'Управление визами');
        $this->addChild('manager', $manageStation);
    }

    public function safeDown()
    {
        $this->removePermission('manage-visa');
    }
}