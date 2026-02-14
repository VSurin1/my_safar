<?php

use yii\db\Migration;

/**
 * Class m240918_162716_add__unique_index__to__name__column
 */
class m240918_162716_add__unique_index__to__name__column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex(
            'name-unique',
            'room_type_placement',
            'name',
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('name-unique', 'room_type_placement');
    }
}
