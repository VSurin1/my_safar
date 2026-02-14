<?php

use yii\db\Migration;

/**
 * Class m231017_095805_add_column_tour_with_free_placement_to_tour_core_table
 */
class m231017_095805_add_column_tour_with_free_placement_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%tour_core}}',
            'tour_with_free_placement',
            $this->integer()->notNull()->defaultValue(0)
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'tour_with_free_placement');
    }

}
