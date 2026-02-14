<?php

use yii\db\Migration;

/**
 * Class m210416_095110_excursion_requests
 */
class m210416_095110_update_tour_core extends Migration
{

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour_core', 'is_flight', $this->boolean()->defaultValue(1));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour_core', 'is_flight');
    }

    public function getPref()
    {
        return $this->db->tablePrefix;
    }

}
