<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class AboutUsPageContent extends \yii\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'about_us_page_content';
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
            [['first_block_title_after_stars', 'first_block_title_with_arrow', 'first_block_main_title',
                'first_block_first_card_title', 'first_block_first_card_desc',
                'first_block_second_card_title', 'first_block_second_card_desc', 'first_block_third_card_title',
                'first_block_third_card_desc', 'first_block_four_card_title', 'first_block_four_card_desc',
                'second_block_title_with_arrow', 'second_block_main_title',
                'second_block_main_desc', 'second_block_first_card_title',
                'second_block_first_card_desc', 'second_block_second_card_title', 'second_block_second_card_desc',
                'second_block_third_card_title', 'second_block_third_card_desc', 'second_block_four_card_title',
                'second_block_four_card_desc', 'third_block_title_with_arrow', 'third_block_main_title',
                'third_block_button_text', 'four_block_title_with_arrow', 'four_block_main_title',
                'four_block_main_desc', 'second_block_video_link'], 'string', 'max' => 255],
            [['first_block_main_text'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'first_block_title_after_stars' => 'Первый блок заголовок под звездочками',
            'first_block_title_with_arrow' => 'Первый блок заголовок возле стрелки',
            'first_block_main_title' => 'Первый блок основной заголовок',
            'first_block_main_text' => 'Первый блок основной текст',
            'first_block_first_card_title' => 'Первый блок, заголовок у первой карточки',
            'first_block_first_card_desc' => 'Первый блок, описание у первой карточки',
            'first_block_first_card_image' => 'Первый блок, картинка у первой карточки',
            'first_block_second_card_title' => 'Первый блок, заголовок у второй карточки',
            'first_block_second_card_desc' => 'Первый блок, описание у второй карточки',
            'first_block_second_card_image' => 'Первый блок, картинка у второй карточки',
            'first_block_third_card_title' => 'Первый блок, заголовок у третьей карточки',
            'first_block_third_card_desc' => 'Первый блок, описание у третьей карточки',
            'first_block_third_card_image' => 'Первый блок, картинка у третьей карточки',
            'first_block_four_card_title' => 'Первый блок, заголовок у четвертой карточки',
            'first_block_four_card_desc' => 'Первый блок, описание у четвертой карточки',
            'first_block_four_card_image' => 'Первый блок, картинка у четвертой карточки',
            'first_block_image' => 'Первый блок картинка',
            'second_block_title_with_arrow' => 'Второй блок, заголовок у стрелочки',
            'second_block_main_title' => 'Второй блок, основной заголовок',
            'second_block_main_desc' => 'Второй блок, основное описание',
            'second_block_video_background_image' => 'Второй блок, фоновая картинка у видео',
            'second_block_video_link' => 'Второй блок, ссылка на видео (ссылка должна быть на vimeo)',
            'second_block_first_card_title' => 'Второй блок, заголовок первой карточки',
            'second_block_first_card_desc' => 'Второй блок, описание первой карточки',
            'second_block_second_card_title' => 'Второй блок, заголовок второй карточки',
            'second_block_second_card_desc' => 'Второй блок, описание второй карточки',
            'second_block_third_card_title' => 'Второй блок, заголовок третьей карточки',
            'second_block_third_card_desc' => 'Второй блок, описание третьей карточки',
            'second_block_four_card_title' => 'Второй блок, заголовок четвертой карточки',
            'second_block_four_card_desc' => 'Второй блок, описание четвертой карточки',
            'third_block_title_with_arrow' => 'Третий блок, заголовок у стрелочки',
            'third_block_main_title' => 'Третий блок, основной заголовок',
            'third_block_button_text' => 'Третий блок, текст кнопки',
            'third_block_image' => 'Третий блок, картинка справа от текста',
            'four_block_title_with_arrow' => 'Четвертый блок, заголовок у стрелочки',
            'four_block_main_title' => 'Четвертый блок, основной заголовок',
            'four_block_main_desc' => 'Четвертый блок, основное описание',
        ];
    }

    public function getFirstCardImage()
    {
        return $this->first_block_first_card_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->first_block_first_card_image : null;
    }

    public function getSecondCardImage()
    {
        return $this->first_block_second_card_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->first_block_second_card_image : null;
    }

    public function getThirdCardImage()
    {
        return $this->first_block_third_card_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->first_block_third_card_image : null;
    }

    public function getFourCardImage()
    {
        return $this->first_block_four_card_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->first_block_four_card_image : null;
    }

    public function getFirstBlockImage()
    {
        return $this->first_block_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->first_block_image : null;
    }

    public function getVideoBackgroundImage()
    {
        return $this->second_block_video_background_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->second_block_video_background_image : null;
    }

    public function getThirdBlockImage()
    {
        return $this->third_block_image ? Yii::$app->params['frontSite']  . '/uploads/about-us/' . $this->id . '/' . $this->third_block_image : null;
    }
}
