<?php

namespace partners\frontend\assets\widget\pages\tour;

use Yii;
use yii\web\AssetBundle;

/**
 *  IndexAssets frontend application asset bundle.
 */
class IndexAssets extends AssetBundle
{
    public function init()
    {
        $this->baseUrl = Yii::$app->params['widgetSiteUrl'];
    }

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/pages/widget/pages/tour/card.css',
    ];
    public $js = [
        'js/pages/widget/pages/tour/index.js',
    ];

    public $depends = [

    ];
}
