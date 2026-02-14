<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%visa_order_person}}`.
 */
class m230824_161729_add_phone_column_to_visa_order_person_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%visa_order_person}}', 'phone', $this->string(255)->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%visa_order_person}}', 'phone');
    }
}
