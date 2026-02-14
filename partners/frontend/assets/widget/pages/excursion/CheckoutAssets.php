<?php

namespace partners\frontend\assets\widget\pages\excursion;

use Yii;
use yii\web\AssetBundle;

/**
 *  CheckoutAssets frontend application asset bundle.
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

    ];
    public $js = [
        'js/pages/widget/pages/excursion/checkout.js',
    ];

    public $depends = [

    ];
}
