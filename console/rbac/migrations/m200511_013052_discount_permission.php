<?php

use yii2mod\rbac\migrations\Migration;

class m200511_013052_discount_permission extends Migration
{
    public function safeUp()
    {
        $manageDiscount = $this->createPermission('manage-discount', 'Управление скидками');
        $this->addChild('manager', $manageDiscount);
    }

    public function safeDown()
    {
        $this->removePermission('manage-discount');
    }
}