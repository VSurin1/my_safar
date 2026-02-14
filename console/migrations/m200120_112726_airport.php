<?php

use yii\db\Migration;

/**
 * Class m200120_112726_airport
 */
class m200120_112726_airport extends Migration
{
    private static $tableName = '{{%airport}}';
    private static $fkCityName = 'fk-airport-city';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'city_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull()->unique(),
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
