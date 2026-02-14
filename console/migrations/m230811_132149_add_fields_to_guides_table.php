<?php

use yii\db\Migration;

/**
 * Class m230811_132149_add_fields_to_guides_table
 */
class m230811_132149_add_fields_to_guides_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%guides}}', 'manager_phone', $this->string(255)->null());
        $this->addColumn('{{%guides}}', 'guide_phone', $this->string(255));
        $this->addColumn('{{%guides}}', 'number_of_trips', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230811_132149_add_fields_to_guides_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230811_132149_add_fields_to_guides_table cannot be reverted.\n";

        return false;
    }
    */
}
