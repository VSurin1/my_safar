<?php

use yii\db\Migration;

/**
 * Class m230904_122856_add_column_is_food_to_tour_core_table
 */
class m230904_122856_add_column_has_food_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'has_food', $this->tinyInteger()->defaultValue(0));
        $this->addColumn('{{%tour_core}}', 'price_food', $this->float()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'has_food');
        $this->dropColumn('{{%tour_core}}', 'price_food');
    }

}
