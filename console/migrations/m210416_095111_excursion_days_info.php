<?php

use yii\db\Migration;

/**
 * Class m210416_095111_excursion_days_info
 */
class m210416_095111_excursion_days_info extends Migration
{

    private static $tableName = '{{%excursion_days_info}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'excursion_id' => $this->integer()->notNull(),
            'date' => $this->dateTime()->null(),
            'price' => $this->float()->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::$tableName);
    }

}
