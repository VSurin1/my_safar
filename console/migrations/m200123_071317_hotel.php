<?php

use yii\db\Migration;

/**
 * Class m200123_071317_hotel
 */
class m200123_071317_hotel extends Migration
{
    private static $tableName = '{{%hotel}}';
    private static $fkCityName = 'fk-hotel-city';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'city_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'rate' => $this->tinyInteger(1)->notNull(),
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
