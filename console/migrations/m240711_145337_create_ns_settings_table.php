<?php

use yii\db\Migration;

/**
 * Handles the creation of table `ns_settings`.
 */
class m240711_145337_create_ns_settings_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('ns_settings', [
            'id' => $this->primaryKey(),
            'domain' => $this->string()->notNull(),
            'ns1' => $this->string()->notNull(),
            'ns2' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('ns_settings');
    }
}
