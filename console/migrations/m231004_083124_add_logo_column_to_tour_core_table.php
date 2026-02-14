<?php

use yii\db\Migration;

/**
 * Class m231004_083124_add_logo_column_to_tour_core_table
 */
class m231004_083124_add_logo_column_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'logo', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'logo');
    }
}
