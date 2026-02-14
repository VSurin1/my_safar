<?php

use yii\db\Migration;

/**
 * Class m250717_114931_add_columns_to_users
 */
class m250717_114931_add_columns_to_users extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user', 'inn', $this->string(100)->notNull()->defaultValue(0));
        $this->addColumn('user', 'bank', $this->string(100)->notNull()->defaultValue(0));
        $this->addColumn('user', 'checking_account', $this->string(100)->notNull()->defaultValue(0));
        $this->addColumn('user', 'bik', $this->string(100)->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

    }

}
