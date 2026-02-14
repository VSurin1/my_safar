<?php

use yii\db\Migration;

/**
 * Class m230728_172433_add_column__logo_airline__tour_table
 */
class m230728_172433_add_column__logo_airline__tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'logo_airline', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'logo_airline');
    }
}
