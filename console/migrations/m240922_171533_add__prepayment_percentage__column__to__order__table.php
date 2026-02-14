<?php

use yii\db\Migration;

/**
 * Class m240922_171533_add__prepayment_percentage__column__to__order__table
 */
class m240922_171533_add__prepayment_percentage__column__to__order__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order', 'prepayment_percentage', $this->integer()->notNull()->defaultValue(100)
            ->comment('Процент предоплаты'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order', 'prepayment_percentage');
    }
}
