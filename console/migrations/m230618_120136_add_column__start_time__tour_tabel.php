<?php

use yii\db\Migration;

/**
 * Class m230618_120136_add_column__start_time__tour_tabel
 */
class m230618_120136_add_column__start_time__tour_tabel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'start_time', $this->time()->notNull()->after('start_date'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'start_time');
    }
}
