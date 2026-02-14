<?php

use yii\db\Migration;

/**
 * Class m240325_004651_alert_avia_transfers_table
 */
class m240325_004651_alert_avia_transfers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%avia_transfers}}', 'desc_avia_company', $this->text()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%avia_transfers}}', 'desc_avia_company', $this->string()->notNull());
    }
}
