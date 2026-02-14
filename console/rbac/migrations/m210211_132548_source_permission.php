<?php

use yii2mod\rbac\migrations\Migration;

/**
 * Class m210211_132548_source_permission
 */
class m210211_132548_source_permission extends Migration
{
    public function safeUp()
    {
        $manageSource = $this->createPermission('manage-source', 'Управление туроператорами');
        $this->addChild('manager', $manageSource);
    }

    public function safeDown()
    {
        $this->removePermission('manage-source');
    }
}
