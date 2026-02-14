<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour}}`.
 */
class m240419_022434_add_small_desc_column_to_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'small_desc', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'small_desc');
    }
}
