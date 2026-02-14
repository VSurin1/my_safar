<?php

use yii\db\Migration;

/**
 * Class m240321_114114_alert_avia_direction_voucher_notes_table
 */
class m240321_114114_alert_avia_direction_voucher_notes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%avia_direction_voucher_notes}}', 'note_text', $this->text()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%avia_direction_voucher_notes}}', 'note_text', $this->string()->notNull());
    }
}
