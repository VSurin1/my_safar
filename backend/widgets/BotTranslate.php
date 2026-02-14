<?php

namespace backend\widgets;

use yii\base\Widget;

class BotTranslate extends Widget
{
    public function run()
    {
        return false;
        $this->view->registerCssFile('/css/widgets/bot-translate.css');
        $this->view->registerJsFile('/js/widgets/bot-translate.js', ['depends' => 'yii\web\JqueryAsset']);

        return $this->render('bot-translate');
    }
}