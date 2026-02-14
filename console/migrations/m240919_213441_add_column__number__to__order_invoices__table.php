<?php

use yii\db\Migration;

/**
 * Class m240919_213441_add_column__number__to__order_invoices__table
 */
class m240919_213441_add_column__number__to__order_invoices__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        if ($this->db->getTableSchema('order_invoices')->getColumn('number') === null) {
            $this->addColumn('order_invoices', 'number', $this->string()->notNull()->defaultValue(1)->after('object_id'));

            $this->dropIndex('idx-unique-object_id-type_order-type', 'order_invoices');

            $this->createIndex(
                'idx-unique-object_id-type_order-type-number',
                'order_invoices',
                ['object_id', 'number', 'type_order', 'type'],
                true
            );
        }
    }
}
