<?php

use yii\db\Migration;

/**
 * Class m240208_181056_create_additional_services_table
 */
class m240208_181056_create_additional_services_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%additional_service}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'desc' => $this->text(),
            'sub_desc' => $this->string(255),
            'type' => $this->integer()->notNull(),
            'price' => $this->decimal(15, 2)->notNull(),
            'enabled_in_tour' => $this->boolean()->defaultValue(true),
            'enabled_in_transfer' => $this->boolean()->defaultValue(true),
            'enabled_in_visa' => $this->boolean()->defaultValue(true),
            'enabled_in_hotel' => $this->boolean()->defaultValue(true),
            'created_at' => $this->dateTime()->null(),
            'updated_at' => $this->dateTime()->null(),
            'deleted_at' => $this->dateTime()->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%additional_service}}');
    }
}
