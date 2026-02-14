<?php


namespace backend\models;


use yii\base\Model;

class SocialSettings extends Model
{
    public $facebook;
    public $twitter;
    public $instagram;
    public $google_plus;

    public function rules()
    {
        return [
            [['facebook', 'twitter', 'instagram', 'google_plus'], 'url'],
        ];
    }

    public function fields()
    {
        return ['facebook', 'twitter', 'instagram', 'google_plus'];
    }

    public function attributes()
    {
        return ['facebook', 'twitter', 'instagram', 'google_plus'];
    }

    public function attributeLabels()
    {
        return [
            'facebook' => 'Ссылка facebook',
            'twitter' => 'Ссылка twitter',
            'instagram' => 'Ссылка instagram',
            'google_plus' => 'Ссылка google_plus',
        ];
    }
}