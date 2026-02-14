<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%order_tourist}}`.
 */
class m230824_164137_add_phone_column_to_order_tourist_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%order_tourist}}', 'phone', $this->string(255)->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order_tourist}}', 'phone');
    }
}
