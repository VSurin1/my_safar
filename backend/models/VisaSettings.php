<?php


namespace backend\models;


use yii\base\Model;

class VisaSettings extends Model
{
    public $price;

    public function rules()
    {
        return [
            [['price'], 'number'],
        ];
    }

    public function fields()
    {
        return ['price'];
    }

    public function attributes()
    {
        return ['price'];
    }

    public function attributeLabels()
    {
        return [
            'price' => 'Цена визы',
        ];
    }
}