<?php

use yii\db\Migration;

/**
 * Class m240220_143348_alert_tour_core_table
 */
class m240220_143348_alert_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'visa', $this->tinyInteger()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'visa');
    }

}
