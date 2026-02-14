<?php

use yii2mod\rbac\migrations\Migration;

class m200129_094825_language_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageLanguage = $this->createPermission('manage-language', 'Управление языками');
        $this->addChild('developer', $manageLanguage);
    }

    public function safeDown()
    {
        $this->removePermission('manage-transfer');
    }
}