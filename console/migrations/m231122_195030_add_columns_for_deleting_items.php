<?php

use yii\db\Migration;

/**
 * Class m231122_195030_add_columns_for_deleting_items
 */
class m231122_195030_add_columns_for_deleting_items extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%pa_room_type_placement}}', 'is_deleted', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%pa_room_type_placement}}', 'is_deleted');
    }

}
