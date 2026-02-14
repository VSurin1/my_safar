<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%visa_order_person}}`.
 */
class m240220_114358_add_scan_photo_column_to_visa_order_person_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%visa_order_person}}', 'scan_photo', $this->string()->notNull()->after('tour_program'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%visa_order_person}}', 'scan_photo');
    }
}
