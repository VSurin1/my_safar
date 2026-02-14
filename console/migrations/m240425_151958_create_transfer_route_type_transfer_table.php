<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%transfer_route_type_transfer}}`.
 */
class m240425_151958_create_transfer_route_type_transfer_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%transfer_route_type_transfer}}', [
            'id' => $this->primaryKey(),
            'transfer_route_id' => $this->integer()->notNull(),
            'transfer_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%transfer_route_type_transfer}}');
    }
}
