<?php

use yii\db\Migration;

/**
 * Class m200211_122721_add_euro_to_exchange
 */
class m200211_122721_add_euro_to_exchange extends Migration
{
    private static $tableName = '{{%exchange_rate}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert(self::$tableName, ['title' => 'EUR', 'rate' => 1.00]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete(self::$tableName, ['title' => 'EUR']);
    }
}
