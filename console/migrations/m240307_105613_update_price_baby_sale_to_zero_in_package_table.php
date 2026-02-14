<?php

use yii\db\Migration;

/**
 * Class m240307_105613_change_data_in_package_table
 */
class m240307_105613_update_price_baby_sale_to_zero_in_package_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->update('{{%package}}', ['price_baby_sale' => 0]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Данные удалены без возратно 
    }
}
