<?php

use yii\db\Migration;

/**
 * Class m251001_123314_add_days_fields_to_tour_table
 */
class m251001_123314_add_days_fields_to_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour}}', 'days_medina', $this->integer()->defaultValue(0)->comment('Количество дней в Медине'));
        $this->addColumn('{{%tour}}', 'days_mecca', $this->integer()->defaultValue(0)->comment('Количество дней в Мекке'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour}}', 'days_medina');
        $this->dropColumn('{{%tour}}', 'days_mecca');
    }

}
