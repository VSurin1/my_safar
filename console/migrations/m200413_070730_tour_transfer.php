<?php

use yii\db\Migration;

/**
 * Class m200413_070730_tour_transfer
 */
class m200413_070730_tour_transfer extends Migration
{
    private static $tableName = '{{%tour_transfer}}';
    private static $fkTourName = 'fk-tour_transfer-tour';
    private static $fkTransferName = 'fk-tour_transfer-transfer';
    private static $fkCoreTransferName = 'fk-tour_transfer-tour_core_transfer_route';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'transfer_id' => $this->integer()->notNull(),
            'tour_core_transfer_route_id' => $this->integer()->notNull(),
            'date' => $this->date()->notNull(),
            'time' => $this->time()->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkTransferName, self::$tableName, 'transfer_id', '{{%transfer}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkCoreTransferName, self::$tableName, 'tour_core_transfer_route_id', '{{%tour_core_transfer_route}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkTransferName, self::$tableName);
        $this->dropForeignKey(self::$fkCoreTransferName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
