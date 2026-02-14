<?php

use yii\db\Migration;

/**
 * Class m200410_064859_about_page
 */
class m200410_064859_about_page extends Migration
{
    private static $tableName = '{{%page}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $html = <<<HTML
            <h4 class="text-center">Страница на стадии наполнения</h4>
        HTML;


        $this->insert(self::$tableName, [
            'slug' => 'about',
            'title' => 'О нас',
            'content' => $html,
            'deletable' => false,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete(self::$tableName, ['slug' => 'about']);
    }
}
