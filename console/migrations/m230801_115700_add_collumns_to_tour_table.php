<?php

use yii\db\Migration;

/**
 * Class m230801_115700_add_collumns_to_tour_table
 */
class m230801_115700_add_collumns_to_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour}}', 'guide_id', $this->integer()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour}}', 'guide_id');
    }


}
