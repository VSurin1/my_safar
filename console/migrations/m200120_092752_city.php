<?php

use yii\db\Migration;

/**
 * Class m200120_092752_city
 */
class m200120_092752_city extends Migration
{
    private static $tableName = '{{%city}}';
    private static $fkCountryName = 'fk-city_id-country_id';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'country_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull()->unique(),
        ]);

        $this->addForeignKey(self::$fkCountryName, self::$tableName, 'country_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkCountryName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
