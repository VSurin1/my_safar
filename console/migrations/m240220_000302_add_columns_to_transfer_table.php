<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transfer}}`.
 */
class m240220_000302_add_columns_to_transfer_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%transfer}}', 'transfer_order_desc', $this->text());
        $this->addColumn('{{%transfer}}', 'transfer_order_notation', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transfer}}', 'transfer_order_desc');
        $this->dropColumn('{{%transfer}}', 'transfer_order_notation');
    }
}
