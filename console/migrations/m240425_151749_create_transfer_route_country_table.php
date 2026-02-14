<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%transfer_route_country}}`.
 */
class m240425_151749_create_transfer_route_country_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%transfer_route_country}}', [
            'id' => $this->primaryKey(),
            'transfer_route_id' => $this->integer()->notNull(),
            'country_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%transfer_route_country}}');
    }
}
