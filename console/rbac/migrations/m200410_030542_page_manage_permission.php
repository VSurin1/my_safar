<?php

use yii2mod\rbac\migrations\Migration;

class m200410_030542_page_manage_permission extends Migration
{
    public function safeUp()
    {
        $managePage = $this->createPermission('manage-page', 'Управление страницами');
        $this->addChild('admin', $managePage);
    }

    public function safeDown()
    {
        $this->removePermission('manage-page');
    }
}