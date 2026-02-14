<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour_core}}`.
 */
class m240216_220228_add_order_desc_and_order_notation_column_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'order_desc', $this->text());
        $this->addColumn('{{%tour_core}}', 'order_notation', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'order_desc');
        $this->dropColumn('{{%tour_core}}', 'order_notation');
    }
}
