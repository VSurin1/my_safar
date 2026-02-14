<?php

use yii\db\Migration;

/**
 * Class m230809_132757_user_auth_sms_table
 */
class m230809_132757_user_auth_sms_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user_auth_sms}}', [
            'id' => $this->primaryKey(),
            'phone' => $this->string()->notNull(),
            'code' => $this->string()->notNull(),
            'status' => $this->tinyInteger(1)->notNull()->defaultValue(0),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230809_132757_user_auth_sms_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230809_132757_user_auth_sms_table cannot be reverted.\n";

        return false;
    }
    */
}
