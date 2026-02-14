<?php

namespace frontend\widgets;

use common\models\modules\ModuleSettings;
use Yii;
use yii\base\Widget;

class Call extends Widget
{
    public $tourPageWidgetClass = '';

    public function run()
    {
        return $this->render('call/call', ['tourPageWidgetClass' => $this->tourPageWidgetClass]);
    }
}