<?php

namespace frontend\widgets\popup;

use yii\base\Widget;

class TourInfoPopup extends Widget
{
    public $tour;

    public function run()
    {
        return $this->render('tour-info', ['tour' => $this->tour]);
    }
}