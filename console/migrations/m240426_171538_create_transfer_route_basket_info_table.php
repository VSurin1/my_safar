<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%transfer_route_basket_info}}`.
 */
class m240426_171538_create_transfer_route_basket_info_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%transfer_route_basket_info}}', [
            'id' => $this->primaryKey(),
            'transfer_route_id' => $this->integer()->notNull(),
            'title' => $this->string(50)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%transfer_route_basket_info}}');
    }
}
