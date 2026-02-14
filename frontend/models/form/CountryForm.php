<?php

namespace frontend\models\form;

use yii\base\Model;

class CountryForm extends Model
{
    public $returnURL = null;

    public function rules()
    {
        return [
            ['returnURL', 'safe'],
        ];
    }
}