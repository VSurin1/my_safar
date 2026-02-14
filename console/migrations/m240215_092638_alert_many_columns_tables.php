<?php

use yii\db\Migration;

/**
 * Class m240215_092638_alert_many_columns_tables
 */
class m240215_092638_alert_many_columns_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('tour', 'status', $this->smallInteger()->defaultValue(1)->null());
        $this->alterColumn('tour', 'type_tour', $this->smallInteger(6)->defaultValue(1)->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('tour', 'status', $this->smallInteger()->notNull());
        $this->alterColumn('tour', 'type_tour', $this->smallInteger(6)->defaultValue(1)->notNull());
    }

}
