<?php

use yii\db\Migration;

/**
 * Class m200131_104116_add_default_lang
 */
class m200131_104116_add_default_country extends Migration
{
    private static $tableName = '{{%country}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $ruLangId = Yii::$app->getDb()->createCommand("SELECT id FROM `language` WHERE code=:code", ['code' => 'ru'])->queryScalar();

        $this->insert(self::$tableName, [
            'title' => 'Россия',
            'code' => 'RU',
            'language_id' => $ruLangId,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete(self::$tableName, ['code' => 'RU']);
    }
}
