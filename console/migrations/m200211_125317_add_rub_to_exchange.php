<?php

use yii\db\Migration;

/**
 * Class m200211_125317_add_rub_to_exchange
 */
class m200211_125317_add_rub_to_exchange extends Migration
{
    private static $tableName = '{{%exchange_rate}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert(self::$tableName, ['title' => 'RUB', 'rate' => 1.00]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete(self::$tableName, ['title' => 'RUB']);
    }
}
