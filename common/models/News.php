<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use Yii;

class News extends \yii\db\ActiveRecord
{

    const TYPE_SITE = 1;
    const TYPE_APP = 2;

    public static function tableName()
    {
        return 'news';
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

    public function rules()
    {
        return [
            [['title', 'desc', 'small_desc', 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['desc'], 'string'],
           // [['type'], 'string'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Заголовок',
            'desc' => 'Описание',
            'small_desc' => 'Краткое описание',
            'image' => 'Изображение',
            'type' => 'Тип',
        ];
    }

    public function getImage()
    {
//        return $this->image ? 'http://localhost:20080' . '/uploads/news/' . $this->id . '/' . $this->image : null;
        return $this->image ? Yii::$app->params['frontSite']  . '/uploads/news/' . $this->id . '/' . $this->image : null;
    }


    /*
    * Autoupdate created_at and updated_at fields.
    */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if($insert)
                $this->created_at = date('Y-m-d H:i:s');
            $this->updated_at = date('Y-m-d H:i:s');
            return true;
        } else {
            return false;
        }
    }
}