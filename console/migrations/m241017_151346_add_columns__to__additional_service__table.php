<?php

use yii\db\Migration;

/**
 * Class m241017_151346_add_columns__to__additional_service__table
 */
class m241017_151346_add_columns__to__additional_service__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%additional_service}}', 'price_business', $this->decimal(15, 2)
            ->defaultValue(0)->notNull()->after('price'));
    }
}
