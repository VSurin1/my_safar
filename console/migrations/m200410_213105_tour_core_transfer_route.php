<?php

use yii\db\Migration;

/**
 * Class m200410_213105_tour_core_transfer_route
 */
class m200410_213105_tour_core_transfer_route extends Migration
{
    private static $tableName = '{{%tour_core_transfer_route}}';

    private static $fkTourName = 'fk-transfer_route-tour_core';
    private static $fkTransferName = 'fk-transfer_route-transfer';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'transfer_id' => $this->integer()->notNull(),
            'relative_date_in_day' => $this->smallInteger()->notNull(),
            'time' => $this->time()->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour_core}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkTransferName, self::$tableName, 'transfer_id', '{{%transfer}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkTransferName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
