<?php

use yii\db\Migration;

/**
 * Class m230813_195810_add_column__status_is_changed__transfer_order_table
 */
class m230813_195810_add_column__status_is_changed__transfer_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%transfer_order}}',
            'status_is_changed',
            $this->tinyInteger()->defaultValue(1)->after('status')
        );

        $this->update('{{%transfer_order}}', ['status_is_changed' => null]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transfer_order}}', 'status_is_changed');
    }
}
