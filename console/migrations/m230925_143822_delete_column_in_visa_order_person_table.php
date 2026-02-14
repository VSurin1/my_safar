<?php

use yii\db\Migration;

/**
 * Class m230925_143822_delete_column_in_visa_order_person_table
 */
class m230925_143822_delete_column_in_visa_order_person_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%visa_order_person}}', 'photo');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%visa_order_person}}', 'photo', $this->string()->notNull()->after('passport'));
    }

}
