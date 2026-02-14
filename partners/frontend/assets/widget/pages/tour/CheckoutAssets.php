<?php

namespace partners\frontend\assets\widget\pages\tour;

use Yii;
use yii\web\AssetBundle;

/**
 *  ViewAssets frontend application asset bundle.
 */
class CheckoutAssets extends AssetBundle
{
    public function init()
    {
        $this->baseUrl = Yii::$app->params['widgetSiteUrl'];
    }

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/pages/widget/pages/tour/checkout.css',
    ];
    public $js = [
        'js/pages/widget/pages/tour/checkout.js',
    ];

    public $depends = [

    ];
}
