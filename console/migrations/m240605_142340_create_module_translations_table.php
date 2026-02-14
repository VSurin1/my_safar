<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%module_translations}}`.
 */
class m240605_142340_create_module_translations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%module_translations}}', [
            'id' => $this->primaryKey(),
            'lang' => $this->string(5)->notNull()->unique(),
            'enable' => $this->boolean()->notNull()->defaultValue(0),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%module_translations}}');
    }
}
