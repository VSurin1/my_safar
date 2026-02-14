<?php

use yii\db\Migration;

/**
 * Class m210416_095109_excursion_gallery
 */
class m210416_095109_excursion_gallery extends Migration
{

    private static $tableName = '{{%excursion_gallery}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'excursion_id' => $this->integer()->notNull(),
            'src' => $this->string()->null(),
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
