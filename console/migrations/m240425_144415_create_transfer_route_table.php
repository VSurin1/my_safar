<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%transfer_route}}`.
 */
class m240425_144415_create_transfer_route_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%transfer_route}}', [
            'id' => $this->primaryKey(),
            'place_departure' => $this->string(),
            'place_arrival' => $this->string(),
            'price' => $this->decimal(15, 2)->defaultValue('0.00')->notNull(),
            'transfer_order_desc' => $this->text(),
            'transfer_order_notation' => $this->text(),
            'is_deleted' => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%transfer_route}}');
    }
}
