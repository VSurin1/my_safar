<?php

use yii\db\Migration;

/**
 * Class m200120_112726_airport
 */
class m200131_094218_station_table extends Migration
{
    private static $tableName = '{{%station}}';
    private static $fkCityName = 'fk-station-city';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'city_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
        ]);

        $this->addForeignKey(self::$fkCityName, self::$tableName, 'city_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkCityName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
