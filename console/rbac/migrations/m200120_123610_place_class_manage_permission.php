<?php

use yii2mod\rbac\migrations\Migration;

class m200120_123610_place_class_manage_permission extends Migration
{
    public function safeUp()
    {
        $managePlaceClass = $this->createPermission('manage-place-class', 'Управление классами мест в рейсе');
        $this->addChild('admin', $managePlaceClass);
    }

    public function safeDown()
    {
        $this->removePermission('manage-place-class');
    }
}