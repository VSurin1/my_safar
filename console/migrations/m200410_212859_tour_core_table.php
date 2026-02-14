<?php

use yii\db\Migration;

/**
 * Class m200410_212859_tour_core_table
 */
class m200410_212859_tour_core_table extends Migration
{
    private static $tableName = '{{%tour_core}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'status' => $this->smallInteger()->unsigned()->notNull(),
            'number_of_adults' => $this->smallInteger()->unsigned()->defaultValue(1)->notNull(),
            'number_of_children' => $this->smallInteger()->unsigned()->defaultValue(0)->notNull(),
            'price' => $this->decimal(15, 2)->notNull(),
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
