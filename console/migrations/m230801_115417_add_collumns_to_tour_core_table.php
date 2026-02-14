<?php

use yii\db\Migration;

/**
 * Class m230801_115417_add_collumns_to_tour_core_table
 */
class m230801_115417_add_collumns_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'guide_id', $this->integer()->null());

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'guide_id');
    }


}
