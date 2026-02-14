<?php

use yii\db\Migration;

/**
 * Class m200120_134117_plane_flight
 */
class m200120_134117_plane_flight extends Migration
{
    private static $tableName = '{{%plane_flight}}';
    private static $fkFromName = 'fk-plane_flight-from_airport';
    private static $fkToName = 'fk-plane_flight-to_airport';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'time' => $this->time()->notNull(),
            'from_airport_id' => $this->integer()->notNull(),
            'to_airport_id' => $this->integer()->notNull(),
            'status' => $this->tinyInteger()->unsigned()->defaultValue(0)->notNull(),
        ]);

        $this->addForeignKey(self::$fkFromName, self::$tableName, 'from_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkToName, self::$tableName, 'to_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkFromName, self::$tableName);
        $this->dropForeignKey(self::$fkToName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
