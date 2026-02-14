<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tour}}`.
 */
class m240304_144416_add_columns_to_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour}}', 'food', $this->integer());
        $this->addColumn('{{%tour}}', 'food_price', $this->decimal(15, 2)->defaultValue(0));
        $this->addColumn('{{%tour}}', 'visa', $this->integer());
        $this->addColumn('{{%tour}}', 'visa_price', $this->decimal(15, 2)->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour}}', 'food');
        $this->dropColumn('{{%tour}}', 'price');
    }
}
