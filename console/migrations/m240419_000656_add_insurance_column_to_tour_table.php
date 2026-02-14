<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour}}`.
 */
class m240419_000656_add_insurance_column_to_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'insurance', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'insurance');
    }
}
