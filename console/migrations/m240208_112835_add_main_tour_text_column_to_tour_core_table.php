<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour_core}}`.
 */
class m240208_112835_add_main_tour_text_column_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'main_tour_text', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'main_tour_text');
    }
}
