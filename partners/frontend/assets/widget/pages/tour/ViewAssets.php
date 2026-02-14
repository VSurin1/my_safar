<?php

namespace partners\frontend\assets\widget\pages\tour;

use Yii;
use yii\web\AssetBundle;

/**
 *  ViewAssets frontend application asset bundle.
 */
class ViewAssets extends AssetBundle
{
    public function init()
    {
        $this->baseUrl = Yii::$app->params['widgetSiteUrl'];
    }

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/pages/widget/pages/tour/view.css',
    ];
    public $js = [
        'js/pages/widget/pages/tour/view.js',
        'js/pages/widget/pages/tour/view/plugins.js',
        'js/pages/widget/pages/tour/view/app.js',
    ];

    public $depends = [

    ];
}
