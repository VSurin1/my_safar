<?php

use yii\db\Migration;

/**
 * Class m240912_095912_alert_fields_in_visa_order_person_table
 */
class m240912_095912_alert_fields_in_visa_order_person_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('visa_order_person', 'tour_program', $this->string()->null());
        $this->alterColumn('visa_order_person', 'scan_photo', $this->string()->null());
    }
}
