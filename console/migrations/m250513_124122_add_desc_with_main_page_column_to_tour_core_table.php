<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour_core}}`.
 */
class m250513_124122_add_desc_with_main_page_column_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour_core', 'desc_with_main_page', $this->text()->after('img'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour_core', 'desc_with_main_page');
    }
}
