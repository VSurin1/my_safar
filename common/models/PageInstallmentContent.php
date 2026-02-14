<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class PageInstallmentContent extends \yii\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'page_installment_content';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_title_with_arrow', 'title_first_block', 'name_first_tab', 'name_second_tab', 
            'name_three_tab', 'first_item_after_tabs', 'second_item_after_tabs', 'three_item_after_tabs', 
            'title_consultation', 'number_consultation', 'second_title_with_arrow', 'title_second_block', 'description_second_block', 
            'three_title_with_arrow', 'title_three_block', 'description_three_block', 'first_block_link_near_microphone'], 'string', 'max' => 255],
            [['text_first_tab', 'text_second_tab', 'text_three_tab'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'first_block_image' => 'Первый блок, картинка',
            'first_title_with_arrow' => 'Первый блок, заголовок возле стрелки',
            'title_first_block' => 'Первый блок, основной заголовок',
            'name_first_tab' => 'Первый блок, название первого таба',
            'text_first_tab' => 'Первый блок, текст первого таба',
            'name_second_tab' => 'Первый блок, название второго таба',
            'text_second_tab' => 'Первый блок, текст второго таба',
            'name_three_tab' => 'Первый блок, название третьего таба',
            'text_three_tab' => 'Первый блок, текст третьего таба',
            'first_item_after_tabs' => 'Первый блок, текст первого элемента после табов',
            'second_item_after_tabs' => 'Первый блок, текст второго элемента после табов',
            'three_item_after_tabs' => 'Первый блок, текст третьего элемента после табов',
            'title_consultation' => 'Первый блок, верхний заголовок возле иконки наушников',
            'number_consultation' => 'Первый блок, нижний текст возле иконки наушников',
            'first_block_link_near_microphone' => 'Первый блок, ссылка нижнего элемента возле иконки наушников',
            'second_title_with_arrow' => 'Второй блок, заголовок возле стрелки',
            'title_second_block' => 'Второй блок, основной заголовок',
            'description_second_block' => 'Второй блок, описание',
            'second_block_image' => 'Второй блок, картинка',
            'three_title_with_arrow' => 'Третий блок, заголовок возле стрелки',
            'title_three_block' => 'Третий блок, основной заголовок',
            'description_three_block' => 'Третий блок, описание',
        ];
    }

    public function getFirstBlockImage()
    {
        return $this->first_block_image ? Yii::$app->params['frontSite']  . '/uploads/installment-page-content/' . $this->id . '/' . $this->first_block_image : null;
    }

    public function getSecondBlockImage()
    {
        return $this->second_block_image ? Yii::$app->params['frontSite']  . '/uploads/installment-page-content/' . $this->id . '/' . $this->second_block_image : null;
    }

}
