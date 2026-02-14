<?php

use yii\db\Migration;

/**
 * Class m241017_121953_add_columns__to__orders_add_service_train__table
 */
class m241017_121953_add_columns__to__orders_add_service_train__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%orders_add_service_train}}', 'departure_way_return', $this->string(255));
        $this->addColumn('{{%orders_add_service_train}}', 'arrival_way_return', $this->string(255));
        $this->addColumn('{{%orders_add_service_train}}', 'date_return', $this->string(255));
        $this->addColumn('{{%orders_add_service_train}}', 'is_return', $this->boolean()->defaultValue(false));
        $this->addColumn('{{%orders_add_service_train}}', 'service_return', $this->integer());
    }
}
