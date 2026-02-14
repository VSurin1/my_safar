<?php

use yii\db\Migration;

/**
 * Class m250924_182400_add_gallery_to_guides_table
 */
class m250924_182400_alert_guides_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('guides', 'gallery', $this->text()->null()->comment('Галерея JSON'));
        $this->alterColumn('guides', 'leader_group_rating', $this->decimal(3,2)->null()->comment('Рейтинг гида'));
        $this->addColumn('guides', 'languages', $this->string()->null()->comment('Языки гида'));
        $this->addColumn('guides', 'position', $this->string(255)->null()->comment('Должность'));
        $this->addColumn('guides', 'email', $this->string(255)->null()->comment('Email'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('guides', 'gallery');
        $this->dropColumn('guides', 'languages');
        $this->dropColumn('guides', 'position');
        $this->dropColumn('guides', 'email');
    }
}
