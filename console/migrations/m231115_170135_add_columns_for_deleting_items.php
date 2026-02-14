<?php

use yii\db\Migration;

/**
 * Class m231115_170135_add_columns_for_deleting_items
 */
class m231115_170135_add_columns_for_deleting_items extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%tour}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%excursion}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%hotel}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%hotel_room}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%visa_view}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%transfer}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%city}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%country}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%transfer_airport}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%package}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%room_type_placement}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%transfer_type}}', 'is_deleted', $this->integer());
        $this->addColumn('{{%guides}}', 'is_deleted', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'is_deleted');
        $this->dropColumn('{{%tour}}', 'is_deleted');
        $this->dropColumn('{{%excursion}}', 'is_deleted');
        $this->dropColumn('{{%hotel}}', 'is_deleted');
        $this->dropColumn('{{%hotel_room}}', 'is_deleted');
        $this->dropColumn('{{%visa_view}}', 'is_deleted');
        $this->dropColumn('{{%transfer}}', 'is_deleted');
        $this->dropColumn('{{%city}}', 'is_deleted');
        $this->dropColumn('{{%country}}', 'is_deleted');
        $this->dropColumn('{{%transfer_airport}}', 'is_deleted');
        $this->dropColumn('{{%package}}', 'is_deleted');
        $this->dropColumn('{{%room_type_placement}}', 'is_deleted');
        $this->dropColumn('{{%transfer_type}}', 'is_deleted');
        $this->dropColumn('{{%guides}}', 'is_deleted');
    }
}
