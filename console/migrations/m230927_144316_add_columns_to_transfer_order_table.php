<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transfer_order}}`.
 */
class m230927_144316_add_columns_to_transfer_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%transfer_order}}', 'from_city', $this->integer()->notNull()->after('transfer_airport_id'));
        $this->addColumn('{{%transfer_order}}', 'to_city', $this->integer()->notNull()->after('from_city'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transfer_order}}', 'from_city');
        $this->dropColumn('{{%transfer_order}}', 'to_city');
    }
}
