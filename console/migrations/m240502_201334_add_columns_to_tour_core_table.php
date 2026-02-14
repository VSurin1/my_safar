<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour_core}}`.
 */
class m240502_201334_add_columns_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour_core', 'en_logo', $this->text()->after('logo'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour_core', 'en_logo');
    }
}
