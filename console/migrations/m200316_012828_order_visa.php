<?php

use yii\db\Migration;

/**
 * Class m200316_012828_order_visa
 */
class m200316_012828_order_visa extends Migration
{
    private static $tableName = '{{%order_visa}}';
    private static $fkOrderName = 'fk-order_visa-order';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->null(),
            'type' => $this->smallInteger()->notNull(),
            'passport_scan' => $this->string()->notNull(),
            'photo' => $this->string()->notNull(),
            'gender' => $this->smallInteger()->notNull(),
            'full_name' => $this->string()->notNull(),
            'nationality' => $this->string()->notNull(),
            'date_of_birth' => $this->date()->notNull(),
            'phone' => $this->string()->notNull(),
            'series_and_passport_number' => $this->string()->notNull(),
            'issued_by' => $this->string()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey(self::$fkOrderName, self::$tableName, 'order_id', '{{%order}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkOrderName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
