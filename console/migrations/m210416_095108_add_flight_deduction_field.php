<?php

use yii\db\Migration;

/**
 * Class m210416_095108_add_flight_deduction_field
 */
class m210416_095108_add_flight_deduction_field extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour_core', 'flight_deduction', $this->float());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour_core', 'flight_deduction');
    }

    public function getPref()
    {
        return $this->db->tablePrefix;
    }

}
