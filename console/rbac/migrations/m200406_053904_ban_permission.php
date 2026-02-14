<?php

use yii2mod\rbac\migrations\Migration;

class m200406_053904_ban_permission extends Migration
{
    public function safeUp()
    {
        $ban = $this->createPermission('ban', 'Ban', 'common\rbac\BanRule');
        $this->addChild('manager', $ban);
    }

    public function safeDown()
    {
        $this->removePermission('ban');
    }
}