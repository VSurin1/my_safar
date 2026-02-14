<?php

namespace frontend\widgets\popup;

use yii\base\Widget;

class QrPopup extends Widget
{
    public function run()
    {
        return $this->render('qr-popup');
    }
}