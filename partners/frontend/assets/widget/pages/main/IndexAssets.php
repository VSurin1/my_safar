<?php

namespace partners\frontend\assets\widget\pages\main;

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
        'css/pages/widget/pages/main/index.css',
    ];
    public $js = [
        'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js',
        'js/pages/widget/pages/main/index_lib.js',
        'js/pages/widget/pages/main/calendar.js',
        'js/pages/widget/pages/main/index.js',
    ];
}
