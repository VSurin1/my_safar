<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%module_currencies}}`.
 */
class m240605_195126_create_module_currencies_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%module_currencies}}', [
            'id' => $this->primaryKey(),
            'currency' => $this->string(5)->notNull()->unique(),
            'enable' => $this->boolean()->notNull()->defaultValue(0),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%module_currencies}}');
    }
}
