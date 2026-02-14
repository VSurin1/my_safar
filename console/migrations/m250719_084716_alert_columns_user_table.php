<?php

use yii\db\Migration;

/**
 * Class m250719_084716_alert_columns_user_table
 */
class m250719_084716_alert_columns_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('user', 'inn',
            $this->string(100)->null()
        );
        $this->alterColumn('user', 'bank',
            $this->string(100)->null()
        );
        $this->alterColumn('user', 'checking_account',
            $this->string(100)->null()
        );
        $this->alterColumn('user', 'bik',
            $this->string(100)->null()
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

    }

}
