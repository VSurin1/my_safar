<?php

use yii2mod\rbac\migrations\Migration;

class m200122_165123_exchange_rate_manage_permission extends Migration
{
    public function safeUp()
    {
        $manageExchangeRate = $this->createPermission('manage-exchange-rate', 'Управление курсом валют');
        $this->addChild('admin', $manageExchangeRate);
    }

    public function safeDown()
    {
        $this->removePermission('manage-exchange-rate');
    }
}