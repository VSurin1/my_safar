<?php

use yii\db\Migration;

/**
 * Class m230813_195756_add_column__status_is_changed__visa_order_table
 */
class m230813_195756_add_column__status_is_changed__visa_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%visa_order}}',
            'status_is_changed',
            $this->tinyInteger()->defaultValue(1)->after('status')
        );

        $this->update('{{%visa_order}}', ['status_is_changed' => null]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%visa_order}}', 'status_is_changed');
    }
}
