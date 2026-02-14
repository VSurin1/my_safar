<?php

use yii\db\Migration;

/**
 * Class m230818_154525_add_capacity_field_to_beds_table
 */
class m230818_154525_add_capacity_field_to_beds_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%beds}}', 'capacity', $this->integer()->null()->defaultValue(1));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%beds}}', 'capacity');
    }

}
