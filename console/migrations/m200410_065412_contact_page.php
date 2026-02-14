<?php

use yii\db\Migration;

/**
 * Class m200410_065412_contact_page
 */
class m200410_065412_contact_page extends Migration
{
    private static $tableName = '{{%page}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $html = <<<HTML
            E-mail:
            <a href="#" class="contacts-info__highlighted">support@umrahbooking.ru</a>
            <br>
            <br>
            <address>
                Представительство в Кыргызстане:
                <br>
                <br>
                <span class="contacts-info__highlighted">г. Бишкек  ул. Ахунбаева 195</span>
                <br>
                Тел: <a href="#" class="contacts-info__link">+ (996) 312 901424</a>
                <br>
                <a href="#" class="contacts-info__link" style="margin-left: 37px;">+ (996) 509061122</a>
                <br>
                <br>
                <span class="contacts-info__highlighted">г. Ош  ул. Масалиева 28/20</span>
                <br>
                Тел: <a href="#" class="contacts-info__link">+ (996) 3222 45858</a>
                <br>
                <a href="#" class="contacts-info__link" style="margin-left: 37px;">+ (996) 554045858</a>
            </address>
        HTML;


        $this->insert(self::$tableName, [
            'slug' => 'contact',
            'title' => 'Контакты',
            'content' => $html,
            'deletable' => false,
            'template' => 'contact',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete(self::$tableName, ['slug' => 'contact']);
    }
}
