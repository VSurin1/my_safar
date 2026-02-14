<?php

namespace frontend\widgets\popup;

use common\models\Contacts;
use yii\base\Widget;

class ExcursionPopup extends Widget
{
    public function run()
    {
        return $this->render('excursion-popup');
    }
}