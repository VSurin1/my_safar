<?php

namespace common\models;

use yii\db\ActiveRecord;
use Yii;

class FooterContent extends ActiveRecord
{
    public static function tableName()
    {
        return 'footer_content';
    }

    public function rules()
    {
        return [
            [['footer_phone_number', 'footer_email', 'footer_whatsapp_number', 'footer_facebook',
                'footer_instagram', 'footer_whatsapp', 'footer_telegram', 'footer_youtube'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'footer_phone_number' => 'Номер телефона отображающийся в футере',
            'footer_email' => 'Имейл отображающийся в футере',
            'footer_whatsapp_number' => 'Whatsapp номер, отображающийся в футере',
            'footer_logo' => 'Логотип в footer',
            'footer_facebook' => 'Ссылка на Facebook в футере на иконке',
            'footer_instagram' => 'Ссылка на Instagram в футере на иконке',
            'footer_whatsapp' => 'Ссылка на WhatsApp в футере на иконке',
            'footer_telegram' => 'Ссылка на Telegram в футере на иконке',
            'footer_youtube' => 'Ссылка на Youtube в футере на иконке',
        ];
    }

    public function getFooterLogo()
    {
        return $this->footer_logo ? Yii::$app->params['frontSite']  . '/uploads/footer/' . $this->id . '/' . $this->footer_logo : null;
    }
}