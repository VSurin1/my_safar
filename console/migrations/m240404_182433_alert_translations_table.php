<?php

use yii\db\Migration;

/**
 * Class m240404_182433_alert_translations_table
 */
class m240404_182433_alert_translations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('translations', 'value', 'TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }

}
