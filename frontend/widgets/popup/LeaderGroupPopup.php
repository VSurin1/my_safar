<?php

namespace frontend\widgets\popup;

use yii\base\Widget;

class LeaderGroupPopup extends Widget
{
    public $guide;

    public function run()
    {
        return $this->render('leader-group', ['guide' => $this->guide]);
    }
}