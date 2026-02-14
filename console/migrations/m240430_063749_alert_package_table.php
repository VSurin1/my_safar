<?php

use yii\db\Migration;

/**
 * Class m240430_063749_alert_package_table
 */
class m240430_063749_alert_package_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('package', 'agent_fix_price', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

    }

}
