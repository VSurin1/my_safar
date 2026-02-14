<?php

use yii\db\Migration;

/**
 * Class m200211_123202_add_currency_2_country
 */
class m200211_123202_add_currency_2_country extends Migration
{
    private static $tableName = '{{%country}}';
    private static $fkExchangeRate = 'fk-country-exchange_rate';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'exchange_rate_id', $this->integer());
        $this->addForeignKey(self::$fkExchangeRate, self::$tableName, 'exchange_rate_id', 'exchange_rate', 'id', 'SET NULL', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkExchangeRate, self::$tableName);
        $this->dropColumn(self::$tableName, 'exchange_rate_id');
    }
}
