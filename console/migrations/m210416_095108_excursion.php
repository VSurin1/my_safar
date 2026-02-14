<?php

use yii\db\Migration;

/**
 * Class m210416_095108_excursion
 */
class m210416_095108_excursion extends Migration
{

    private static $tableName = '{{%excursion}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'title' => $this->string()->null(),
            'sub_title' => $this->string()->null(),
            'category' => $this->string()->null(),
            'discount' => $this->float()->null(),
            'image' => $this->string()->null(),
            'short_description' => $this->text()->null(),
            'description' => $this->text()->null(),

            'organizational_details' => $this->text()->null(),
            'meeting_place' => $this->text()->null(),

            'setting_title' => $this->string()->null(),
            'time' => $this->float()->null(),
            'child' => $this->boolean()->null(),
            'action' => $this->string()->null(),
            'setting_sub_title' => $this->string()->null(),
            'price' => $this->float()->null(),
            'type' => $this->string()->null(),

            'guide_avatar' => $this->string()->null(),
            'guide_name' => $this->string()->null(),
            'guide_title' => $this->string()->null(),
            'guide_description' => $this->text()->null(),

            'country_id' => $this->integer()->notNull(),
            'city_id' => $this->integer()->notNull(),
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
