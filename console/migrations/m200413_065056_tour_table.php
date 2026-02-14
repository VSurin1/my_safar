<?php

use yii\db\Migration;

/**
 * Class m200413_065056_tour_table
 */
class m200413_065056_tour_table extends Migration
{
    private static $tableName = '{{%tour}}';
    private static $fkTourCoreName = 'fk-tour-tour_core';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_core_id' => $this->integer()->notNull(),
            'start_date' => $this->date()->notNull(),
            'status' => $this->smallInteger()->unsigned()->notNull(),
            'price' => $this->decimal(15, 2)->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourCoreName, self::$tableName, 'tour_core_id', '{{%tour_core}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourCoreName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
