<?php

use yii\db\Migration;

/**
 * Class m230804_094747_make_nullable_fields_in_user_table
 */
class m230804_094747_make_nullable_fields_in_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->alterColumn('{{%user}}', 'password_hash', $this->string()->null());
         $this->alterColumn('{{%user}}', 'email', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%user}}', 'password_hash', $this->string()->notNull());
        $this->alterColumn('{{%user}}', 'email', $this->string()->notNull());
    }
}
