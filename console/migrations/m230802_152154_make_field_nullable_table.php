<?php

use yii\db\Migration;

/**
 * Class m230802_152154_make_field_nullable_table
 */
class m230802_152154_make_field_nullable_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%top_offers}}', 'image', $this->string()->null());
        $this->alterColumn('{{%news}}', 'image', $this->string()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%top_offers}}', 'image', $this->string()->notNull());
        $this->alterColumn('{{%news}}', 'image', $this->string()->notNull());
    }

}
