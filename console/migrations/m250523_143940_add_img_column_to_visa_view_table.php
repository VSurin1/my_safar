<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%visa_view}}`.
 */
class m250523_143940_add_img_column_to_visa_view_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('visa_view', 'img', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('visa_view', 'img');
    }
}
