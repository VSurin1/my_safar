<?php

use yii\db\Migration;

/**
 * Class m230925_130941_add_img_column_to_transfer_type_table
 */
class m230925_130941_add_img_column_to_transfer_type_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%transfer_type}}', 'img', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%transfer_type}}', 'img');
    }
}
