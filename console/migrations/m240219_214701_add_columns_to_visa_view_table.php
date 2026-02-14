<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%visa_view}}`.
 */
class m240219_214701_add_columns_to_visa_view_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%visa_view}}', 'visa_order_desc', $this->text());
        $this->addColumn('{{%visa_view}}', 'visa_order_notation', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%visa_view}}', 'visa_order_desc');
        $this->dropColumn('{{%visa_view}}', 'visa_order_notation');
    }
}
