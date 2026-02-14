<?php

namespace common\models;


use Yii;

class TopOffers extends \yii\db\ActiveRecord
{

    public static function tableName()
    {
        return 'top_offers';
    }

    public function rules()
    {
        return [
            [['title', 'desc', 'small_desc' , 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['desc'], 'string'],
            [['type'], 'integer'],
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
        return $this->image ? Yii::$app->params['frontSite']  . '/uploads/top-offers/' . $this->id . '/' . $this->image : null;
    }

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