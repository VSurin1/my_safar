<?php

use yii\db\Migration;

/**
 * Class m210416_095110_excursion_requests
 */
class m210416_095110_excursion_requests extends Migration
{

    private static $tableName = '{{%excursion_requests}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'excursion_id' => $this->integer()->notNull(),
            'date' => $this->dateTime()->null(),
            'users' => $this->string()->null(),
            'name' => $this->string()->null(),
            'email' => $this->string()->null(),
            'phone' => $this->string()->null(),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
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
