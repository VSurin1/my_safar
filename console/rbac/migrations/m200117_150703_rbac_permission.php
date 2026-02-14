<?php

use yii2mod\rbac\migrations\Migration;

class m200117_150703_rbac_permission extends Migration
{
    public function safeUp()
    {
        $manageRbac = $this->createPermission('manage-rbac', 'Управления rbac');
        $this->addChild('developer', $manageRbac);
    }

    public function safeDown()
    {
        $this->removePermission('manage-rbac');
    }
}