<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class AgentPageContent extends \yii\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agent_page_content';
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
            [['first_block_title_with_arrow', 'first_block_main_title', 'first_block_first_tab_title',
                'first_block_second_tab_title', 'first_block_third_tab_title',
                'second_block_title_with_arrow', 'second_block_main_title', 'second_block_first_card_title',
                'second_block_second_card_title', 'second_block_third_card_title',
                'third_block_title_with_arrow', 'third_block_main_title',
                'third_block_first_mark_title', 'third_block_second_mark_title', 'third_block_third_mark_title',
                'four_block_title_with_arrow', 'four_block_main_title',
                'four_block_video_link', 'four_block_first_card_title',
                'four_block_second_card_title', 'four_block_third_card_title',
                'four_block_four_card_title', 'five_block_title_with_arrow', 'five_block_main_title', 'five_block_button_text',
                'six_block_text_after_stars', 'six_block_title_with_arrow',
                'six_block_main_title', 'six_block_first_card_title', 'six_block_second_card_title',
                'six_block_third_card_title', 'six_block_four_card_title',
                'seven_block_title_with_arrow', 'seven_block_main_title', 'first_block_link_near_microphone'], 'string', 'max' => 255],
            [['first_block_first_tab_text', 'first_block_second_tab_text', 'first_block_third_tab_text',
              'first_block_first_mark_text', 'first_block_second_mark_text', 'first_block_third_mark_text',
                'first_block_four_mark_text', 'second_block_main_desc', 'second_block_first_card_desc',
                'second_block_second_card_desc', 'second_block_third_card_desc', 'third_block_main_desc',
                'third_block_first_mark_desc', 'third_block_second_mark_desc', 'third_block_third_mark_desc',
                'four_block_main_desc', 'four_block_first_card_desc', 'four_block_second_card_desc',
                'four_block_third_card_desc', 'four_block_four_card_desc', 'six_block_main_desc',
                'six_block_first_card_desc', 'six_block_second_card_desc', 'six_block_third_card_desc',
                'six_block_four_card_desc', 'seven_block_main_desc'], 'string'],
            [['first_block_text_button', 'first_block_title_near_microphone', 'first_block_text_near_microphone',
                'third_block_button_text', 'third_block_title_image', 'third_block_desc_image'], 'string', 'max' => 100]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'first_block_title_with_arrow' => 'Первый блок, заголовок возле стрелочки',
            'first_block_main_title' => 'Первый блок, основной заголовок',
            'first_block_first_tab_title' => 'Первый блок, название первого таба',
            'first_block_first_tab_text' => 'Первый блок, текст первого таба',
            'first_block_second_tab_title' => 'Первый блок, название второго таба',
            'first_block_second_tab_text' => 'Первый блок, текст второго таба',
            'first_block_third_tab_title' => 'Первый блок, название третьего таба',
            'first_block_third_tab_text' => 'Первый блок, текст третьего таба',
            'first_block_first_mark_text' => 'Первый блок, текст возле первой галочки',
            'first_block_second_mark_text' => 'Первый блок, текст возле второй галочки',
            'first_block_third_mark_text' => 'Первый блок, текст возле третьей галочки',
            'first_block_four_mark_text' => 'Первый блок, текст возле четвертой галочки',
            'first_block_text_button' => 'Первый блок, текст кнопки',
            'first_block_title_near_microphone' => 'Первый блок, заголовок элемента возле гарнитуры',
            'first_block_text_near_microphone' => 'Первый блок, описание элемента возле гарнитуры',
            'first_block_link_near_microphone' => 'Первый блок, ссылка нижнего элемента возле гарнитуры',
            'first_block_image' => 'Первый блок, картинка',
            'second_block_title_with_arrow' => 'Второй блок, заголовок возле стрелочки',
            'second_block_main_title' => 'Второй блок, основной заголовок',
            'second_block_main_desc' => 'Второй блок, основное описание',
            'second_block_first_card_image' => 'Второй блок, картинка первой карточки',
            'second_block_first_card_title' => 'Второй блок, заголовок первой карточки',
            'second_block_first_card_desc' => 'Второй блок, описание первой карточки',
            'second_block_second_card_image' => 'Второй блок, картинка второй карточки',
            'second_block_second_card_title' => 'Второй блок, заголовок второй карточки',
            'second_block_second_card_desc' => 'Второй блок, описание второй карточки',
            'second_block_third_card_image' => 'Второй блок, картинка третьей карточки',
            'second_block_third_card_title' => 'Второй блок, заголовок третьей карточки',
            'second_block_third_card_desc' => 'Второй блок, описание третьей карточки',
            'third_block_title_with_arrow' => 'Третий блок, заголовок возле стрелочки',
            'third_block_main_title' => 'Третий блок, основной заголовок',
            'third_block_main_desc' => 'Третий блок, основное описание',
            'third_block_first_mark_title' => 'Третий блок, заголовок первой пометки',
            'third_block_first_mark_desc' => 'Третий блок, описание первой пометки',
            'third_block_second_mark_title' => 'Третий блок, заголовок второй пометки',
            'third_block_second_mark_desc' => 'Третий блок, описание второй пометки',
            'third_block_third_mark_title' => 'Третий блок, заголовок третьей пометки',
            'third_block_third_mark_desc' => 'Третий блок, описание третьей пометки',
            'third_block_button_text' => 'Третий блок, текст кнопки',
            'third_block_title_image' => 'Третий блок, первый текст в блоке на картинке',
            'third_block_desc_image' => 'Третий блок, второй текст в блоке на картинке',
            'third_block_image' => 'Третий блок, картинка',
            'four_block_title_with_arrow' => 'Четвертый блок, заголовок возле стрелочки',
            'four_block_main_title' => 'Четвертый блок, основной заголовок',
            'four_block_main_desc' => 'Четвертый блок, основное описание',
            'four_block_video_background_image' => 'Четвертый блок, фоновая картинка для видео',
            'four_block_video_link' => 'Четвертый блок, ссылка на видео(принимает только ссылки vimeo)',
            'four_block_first_card_title' => 'Четвертый блок, верхний текст первой карточки',
            'four_block_first_card_desc' => 'Четвертый блок, нижний текст первой карточки',
            'four_block_second_card_title' => 'Четвертый блок, верхний текст второй карточки',
            'four_block_second_card_desc' => 'Четвертый блок, нижний текст второй карточки',
            'four_block_third_card_title' => 'Четвертый блок, верхний текст третьей карточки',
            'four_block_third_card_desc' => 'Четвертый блок, нижний текст третьей карточки',
            'four_block_four_card_title' => 'Четвертый блок, верхний текст четвертой карточки',
            'four_block_four_card_desc' => 'Четвертый блок, нижний текст четвертой карточки',
            'five_block_title_with_arrow' => 'Пятый блок, заголовок возле стрелочки',
            'five_block_main_title' => 'Пятый блок, основной заголовок',
            'five_block_button_text' => 'Пятый блок, текст кнопки',
            'five_block_image' => 'Пятый блок, картинка, которая справа от текста',
            'six_block_text_after_stars' => 'Шестой блок, текст под звездами',
            'six_block_title_with_arrow' => 'Шестой блок, заголовок возле стрелочки',
            'six_block_main_title' => 'Шестой блок, основной заголовок',
            'six_block_main_desc' => 'Шестой блок, основное описание',
            'six_block_first_card_image' => 'Шестой блок, картинка первой карточки',
            'six_block_first_card_title' => 'Шестой блок, заголовок первой карточки',
            'six_block_first_card_desc' => 'Шестой блок, описание первой карточки',
            'six_block_second_card_image' => 'Шестой блок, картинка второй карточки',
            'six_block_second_card_title' => 'Шестой блок, заголовок второй карточки',
            'six_block_second_card_desc' => 'Шестой блок, описание второй карточки',
            'six_block_third_card_image' => 'Шестой блок, картинка третьей карточки',
            'six_block_third_card_title' => 'Шестой блок, заголовок третьей карточки',
            'six_block_third_card_desc' => 'Шестой блок, описание третьей карточки',
            'six_block_four_card_image' => 'Шестой блок, картинка четвертой карточки',
            'six_block_four_card_title' => 'Шестой блок, заголовок четвертой карточки',
            'six_block_four_card_desc' => 'Шестой блок, описание четвертой карточки',
            'six_block_image' => 'Шестой блок, картинка, слева от текста',
            'seven_block_title_with_arrow' => 'Седьмой блок, заголовок возле стрелочки',
            'seven_block_main_title' => 'Седьмой блок, основной заголовок',
            'seven_block_main_desc' => 'Седьмой блок, основное описание',

        ];
    }

    public function getFirstBlockMainImage()
    {
        return $this->first_block_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->first_block_image : null;
    }

    public function getSecondBlockFirstCardImage()
    {
        return $this->second_block_first_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->second_block_first_card_image : null;
    }

    public function getSecondBlockSecondCardImage()
    {
        return $this->second_block_second_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->second_block_second_card_image : null;
    }

    public function getSecondBlockThirdCardImage()
    {
        return $this->second_block_third_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->second_block_third_card_image : null;
    }

    public function getThirdBlockMainImage()
    {
        return $this->third_block_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->third_block_image : null;
    }

    public function getFourBlockVideoBackgroundImage()
    {
        return $this->four_block_video_background_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->four_block_video_background_image : null;
    }

    public function getFiveBlockMainImage()
    {
        return $this->five_block_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->five_block_image : null;
    }

    public function getSixBlockFirstCardImage()
    {
        return $this->six_block_first_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->six_block_first_card_image : null;
    }

    public function getSixBlockSecondCardImage()
    {
        return $this->six_block_second_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->six_block_second_card_image : null;
    }

    public function getSixBlockThirdCardImage()
    {
        return $this->six_block_third_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->six_block_third_card_image : null;
    }

    public function getSixBlockFourCardImage()
    {
        return $this->six_block_four_card_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->six_block_four_card_image : null;
    }

    public function getSixBlockMainImage()
    {
        return $this->six_block_image ? Yii::$app->params['frontSite']  . '/uploads/agent-page/' . $this->id . '/' . $this->six_block_image : null;
    }
}
