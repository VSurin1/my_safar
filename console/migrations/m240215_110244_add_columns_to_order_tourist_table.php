<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%order_tourist}}`.
 */
class m240215_110244_add_columns_to_order_tourist_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%order_tourist}}', 'person_category', $this->string()->notNull());
        $this->addColumn('{{%order_tourist}}', 'passport_series', $this->string()->notNull());
        $this->addColumn('{{%order_tourist}}', 'type_of_document', $this->smallInteger()->notNull());
        $this->addColumn('{{%order_tourist}}', 'passport_date_issue', $this->date());
        $this->addColumn('{{%order_tourist}}', 'tourist_count', $this->smallInteger()->notNull());
        $this->addColumn('{{%order_tourist}}', 'not_document', $this->smallInteger()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order_tourist}}', 'person_category');
        $this->dropColumn('{{%order_tourist}}', 'passport_series');
        $this->dropColumn('{{%order_tourist}}', 'type_of_document');
        $this->dropColumn('{{%order_tourist}}', 'passport_date_issue');
        $this->dropColumn('{{%order_tourist}}', 'tourist_count');
        $this->dropColumn('{{%order_tourist}}', 'not_document');
    }
}
