<?php

use yii\db\Migration;

/**
 * Class m200506_135438_discount
 */
class m200506_135438_discount extends Migration
{
    private static $tableName = '{{%discount}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->bigPrimaryKey(),
            'class' => $this->string()->notNull(),
            'start_date' => $this->date()->notNull(),
            'end_date' => $this->date()->notNull(),
            'discount_percent' => $this->smallInteger(),
            'discount_sum' => $this->decimal(15, 2),
            'condition' => $this->json()->notNull(),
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
