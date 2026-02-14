<?php

namespace partners\frontend\assets\widget;

use Yii;
use yii\web\AssetBundle;

/**
 *  CommonAssets frontend application asset bundle.
 */
class CommonAssets extends AssetBundle
{
    public function init()
    {
        $this->baseUrl = Yii::$app->params['widgetSiteUrl'];
    }

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/pages/widget/common/fonts/material-icon.css',
        'css/pages/widget/common/leaflet.css',
        'css/pages/widget/common/plugins.css',
        'css/pages/widget/common/style.css',
        'css/pages/widget/common/calendar.css',
        'css/pages/widget/common/modal.window.css',
    ];
    public $js = [
        'js/pages/widget/common/modal.window.js',
    ];

    public $depends = [

    ];
}
