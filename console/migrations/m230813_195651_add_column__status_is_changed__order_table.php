<?php

use yii\db\Migration;

/**
 * Class m230813_195651_add_column__status_is_changed__order_table
 */
class m230813_195651_add_column__status_is_changed__order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            '{{%order}}',
            'status_is_changed',
            $this->tinyInteger()->defaultValue(1)->after('status')
        );

        $this->update('{{%order}}', ['status_is_changed' => null]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order}}', 'status_is_changed');
    }
}
