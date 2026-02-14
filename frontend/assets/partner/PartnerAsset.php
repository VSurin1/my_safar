<?php

namespace frontend\assets\partner;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class PartnerAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/partner/bootstrap.min.css',
        'css/partner/style.css',
        'css/partner/responsive.css',
        'css/partner/animation.css'
    ];

    public $js = [
        'js/partner/bootstrap.min.js',
        'js/partner/custom.js'
    ];

    public $depends = [
        'yii\web\JqueryAsset'
    ];
}
