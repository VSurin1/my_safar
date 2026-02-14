<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%transfer_route_city}}`.
 */
class m240425_151815_create_transfer_route_city_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%transfer_route_city}}', [
            'id' => $this->primaryKey(),
            'transfer_route_id' => $this->integer()->notNull(),
            'city_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%transfer_route_city}}');
    }
}
