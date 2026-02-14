<?php

use yii\db\Migration;

/**
 * Class m210211_123824_add_source_commission
 */
class m210211_123824_add_source_commission extends Migration
{
    private static $tableName = '{{%source}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'comission', $this->tinyInteger()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'comission');
    }
}
