<?php

use yii\db\Migration;

/**
 * Class m230905_122236_update_tour_core_table
 */
class m230905_122236_update_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%tour_core}}', 'has_food');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%tour_core}}', 'has_food', $this->tinyInteger()->defaultValue(0));
    }

}
