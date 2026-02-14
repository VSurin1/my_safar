<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transfer_order}}`.
 */
class m240501_140709_add_transfer_route_id_column_to_transfer_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transfer_order', 'transfer_route_id', $this->integer()->notNull()->after('transfer_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('transfer_order', 'transfer_route_id');
    }
}
