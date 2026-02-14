<?php

use yii2mod\rbac\migrations\Migration;

class m200123_102424_transfer_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageTransfer = $this->createPermission('manage-transfer', 'Управление трансфером');
        $this->addChild('manager', $manageTransfer);
    }

    public function safeDown()
    {
        $this->removePermission('manage-transfer');
    }
}