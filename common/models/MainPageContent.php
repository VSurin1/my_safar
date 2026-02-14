<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class MainPageContent extends \yii\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'main_page_content';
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
            [['slider_title', 'item1_after_slider', 'item2_after_slider', 'item3_after_slider', 'item4_after_slider', 
            'item5_after_slider', 'item6_after_slider', 'item7_after_slider', 'video_title', 'video_description', 
            'item1_title_after_video', 'item1_description_after_video', 'item2_title_after_video', 'item2_description_after_video', 'item3_title_after_video', 
            'item3_description_after_video', 'title_faq', 'title_free', 'item1_title_free', 'item1_price_free', 'item2_title_free', 'item2_price_free', 
            'item3_title_free', 'item3_price_free', 'title_before_airplane', 'description_before_airplane', 'title_after_airplane', 'description_after_airplane', 
            'airplane_item1_title', 'airplane_item1_description', 'airplane_item2_title', 'airplane_item2_description', 'airplane_item3_title', 
            'airplane_item3_description', 'title_economy', 'description_economy', 'title_after_economy', 'description_after_economy', 
            'message1_item1', 'message2_item1', 'message3_item1', 'message1_item2', 'message2_item2', 'message1_item3', 'message2_item3', 'message3_item3', 
            'message4_item3', 'message1_item4', 'message2_item4', 'message3_item4', 
            'message1_item5', 'message2_item5', 'message3_item5', 'message1_item6', 'message2_item6', 'message3_item6', 
            'message1_item7', 'message2_item7', 'message3_item7', 'title_create_account', 'description_create_account', 'main_title_first_part', 'main_title_second_part', 'main_title_third_part', 'video_link', 'five_block_desc'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => $this->primaryKey(),
            'main_title_first_part' => 'Первый блок с формой, первая часть заголовка',
            'main_title_second_part' => 'Первый блок с формой, выделенная часть заголовка',
            'main_title_third_part' => 'Первый блок с формой, оставшаяся часть заголовка',
            'main_banner_image' => 'Первый блок с формой, фоновая картинка',
            'slider_title' => 'Второй блок со слайдером, основной заголовок',
            'item1_after_slider' => 'Второй блок со слайдером, после слайдера первый элемент заголовок',
            'item1_image_after_slider' => 'Второй блок со слайдером, после слайдера первый элемент картинка',
            'item2_after_slider' => 'Второй блок со слайдером, после слайдера второй элемент заголовок',
            'item2_image_after_slider' => 'Второй блок со слайдером, после слайдера второй элемент картинка',
            'item3_after_slider' => 'Второй блок со слайдером, после слайдера третий элемент заголовок',
            'item3_image_after_slider' => 'Второй блок со слайдером, после слайдера третий элемент картинка',
            'item4_after_slider' => 'Второй блок со слайдером, после слайдера четвертый элемент заголовок',
            'item4_image_after_slider' => 'Второй блок со слайдером, после слайдера четвертый элемент картинка',
            'item5_after_slider' => 'Второй блок со слайдером, после слайдера пятый элемент заголовок',
            'item5_image_after_slider' => 'Второй блок со слайдером, после слайдера пятый элемент картинка',
            'item6_after_slider' => 'Второй блок со слайдером, после слайдера шестой элемент заголовок',
            'item6_image_after_slider' => 'Второй блок со слайдером, после слайдера шестой элемент картинка',
            'item7_after_slider' => 'Второй блок со слайдером, после слайдера седьмой элемент заголовок',
            'item7_image_after_slider' => 'Второй блок со слайдером, после слайдера седьмой элемент картинка',
            'video_title' => 'Третий блок с видео, основной заголовок',
            'video_description' => 'Третий блок с видео, основное описание',
            'video_link' => 'Третий блок с видео, ссылка на видео(поддерживается только vimeo)',
            'video_background_image' => 'Третий блок с видео, фоновая картинка на видео',
            'item1_title_after_video' => 'Третий блок с видео, после видео первый элемент заголовок',
            'item1_description_after_video' => 'Третий блок с видео, после видео первый элемент описание',
            'item1_image_after_video' => 'Третий блок с видео, после видео первый элемент картинка',
            'item2_title_after_video' => 'Третий блок с видео, после видео второй элемент заголовок',
            'item2_description_after_video' => 'Третий блок с видео, после видео второй элемент описание',
            'item2_image_after_video' => 'Третий блок с видео, после видео второй элемент картинка',
            'item3_title_after_video' => 'Третий блок с видео, после видео третий элемент заголовок',
            'item3_description_after_video' => 'Третий блок с видео, после видео третий элемент описание',
            'item3_image_after_video' => 'Третий блок с видео, после видео третий элемент картинка',
            'title_faq' => 'Четвертый блок, основной заголовок',
            'title_free' => 'Пятый блок, основной заголовок',
            'item1_title_free' => 'Пятый блок, первый элемент заголовок',
            'item1_price_free' => 'Пятый блок, первый элемент описание',
            'item2_title_free' => 'Пятый блок, второй элемент заголовок',
            'item2_price_free' => 'Пятый блок, второй элемент описание',
            'item3_title_free' => 'Пятый блок, третий элемент заголовок',
            'item3_price_free' => 'Пятый блок, третий элемент описание',
            'five_block_desc' => 'Пятый блок, описание после элементов',
            'title_before_airplane' => 'Шестой блок, основной заголовок',
            'description_before_airplane' => 'Шестой блок, основное описание',
            'six_block_image' => 'Шестой блок, картинка которая на пересечении белого и серого фона',
            'title_after_airplane' => 'Седьмой блок, основной заголовок',
            'description_after_airplane' => 'Седьмой блок, основное описание',
            'airplane_item1_title' => 'Седьмой блок, первый элемент заголовок',
            'airplane_item1_description' => 'Седьмой блок, первый элемент описание',
            'seven_block_first_item_image' => 'Седьмой блок, первый элемент картинка',
            'airplane_item2_title' => 'Седьмой блок, второй элемент заголовок',
            'airplane_item2_description' => 'Седьмой блок, второй элемент описание',
            'seven_block_second_item_image' => 'Седьмой блок, второй элемент картинка',
            'airplane_item3_title' => 'Седьмой блок, третий элемент заголовок',
            'airplane_item3_description' => 'Седьмой блок, третий элемент описание',
            'seven_block_third_item_image' => 'Седьмой блок, третий элемент картинка',
            'title_economy' => 'Восьмой блок, основной заголовок',
            'description_economy' => 'Восьмой блок, основное описание перед кнопкой',
            'eight_block_image' => 'Восьмой блок, картинка',
            'title_after_economy' => 'Девятый блок, основной заголовок',
            'description_after_economy' => 'Девятый блок, основное описание',
            'message1_item1' => 'Девятый блок, Первая карточка первое сообщение',
            'message2_item1' => 'Девятый блок, Первая карточка второе сообщение',
            'message3_item1' => 'Девятый блок, Первая карточка третее сообщение',
            'message1_item2' => 'Девятый блок, Вторая карточка первое сообщение',
            'message2_item2' => 'Девятый блок, Вторая карточка второе сообщение',
            'message1_item3' => 'Девятый блок, Третяя карточка первое сообщение',
            'message2_item3' => 'Девятый блок, Третяя карточка второе сообщение',
            'message3_item3' => 'Девятый блок, Третяя карточка третее сообщение',
            'message4_item3' => 'Девятый блок, Третяя карточка четвертое сообщение',
            'message1_item4' => 'Девятый блок, Четвертая карточка первое сообщение',
            'message2_item4' => 'Девятый блок, Четвертая карточка второе сообщение',
            'message3_item4' => 'Девятый блок, Четвертая карточка третее сообщение',
            'message1_item5' => 'Девятый блок, Пятая карточка первое сообщение',
            'message2_item5' => 'Девятый блок, Пятая карточка второе сообщение',
            'message3_item5' => 'Девятый блок, Пятая карточка третее сообщение',
            'message1_item6' => 'Девятый блок, Шестая карточка первое сообщение',
            'message2_item6' => 'Девятый блок, Шестая карточка второе сообщение',
            'message3_item6' => 'Девятый блок, Шестая карточка третее сообщение',
            'message1_item7' => 'Девятый блок, Седьмая карточка первое сообщение',
            'message2_item7' => 'Девятый блок, Седьмая карточка второе сообщение',
            'message3_item7' => 'Девятый блок, Седьмая карточка третее сообщение',
            'title_create_account' => 'Десятый блок, основной заголовок',
            'description_create_account' => 'Десятый блок, основное описание',
        ];
    }

    public function getBannerImage()
    {
        return $this->main_banner_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->main_banner_image : null;
    }

    public function getFirstItemImageAfterSlider()
    {
        return $this->item1_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item1_image_after_slider : null;
    }

    public function getSecondItemImageAfterSlider()
    {
        return $this->item2_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item2_image_after_slider : null;
    }

    public function getThirdItemImageAfterSlider()
    {
        return $this->item3_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item3_image_after_slider : null;
    }

    public function getFourItemImageAfterSlider()
    {
        return $this->item4_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item4_image_after_slider : null;
    }

    public function getFiveItemImageAfterSlider()
    {
        return $this->item5_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item5_image_after_slider : null;
    }

    public function getSixItemImageAfterSlider()
    {
        return $this->item6_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item6_image_after_slider : null;
    }

    public function getSevenItemImageAfterSlider()
    {
        return $this->item7_image_after_slider ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item7_image_after_slider : null;
    }

    public function getVideoBackgroundImage()
    {
        return $this->video_background_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->video_background_image : null;
    }

    public function getFirstItemImageAfterVideo()
    {
        return $this->item1_image_after_video ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item1_image_after_video : null;
    }

    public function getSecondItemImageAfterVideo()
    {
        return $this->item2_image_after_video ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item2_image_after_video : null;
    }

    public function getThirdItemImageAfterVideo()
    {
        return $this->item3_image_after_video ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->item3_image_after_video : null;
    }

    public function getSixBlockImage()
    {
        return $this->six_block_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->six_block_image : null;
    }

    public function getSevenBlockFirstItemImage()
    {
        return $this->seven_block_first_item_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->seven_block_first_item_image : null;
    }

    public function getSevenBlockSecondItemImage()
    {
        return $this->seven_block_second_item_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->seven_block_second_item_image : null;
    }

    public function getSevenBlockThirdItemImage()
    {
        return $this->seven_block_third_item_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->seven_block_third_item_image : null;
    }

    public function getEightBlockImage()
    {
        return $this->eight_block_image ? Yii::$app->params['frontSite']  . '/uploads/main-page/' . $this->id . '/' . $this->eight_block_image : null;
    }

}
