<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%installment_order}}`.
 */
class m231128_143258_add_full_name_column_to_installment_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%installment_order}}', 'full_name', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%installment_order}}', 'full_name');
    }
}
