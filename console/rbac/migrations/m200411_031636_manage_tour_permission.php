<?php

use yii2mod\rbac\migrations\Migration;

class m200411_031636_manage_tour_permission extends Migration
{
    public function safeUp()
    {
        $manageStation = $this->createPermission('manage-tour', 'Управление турами');
        $this->addChild('manager', $manageStation);
    }

    public function safeDown()
    {
        $this->removePermission('manage-tour');
    }
}