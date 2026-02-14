<?php

namespace frontend\assets\service;

use yii\web\AssetBundle;
use frontend\assets\AppAsset;

/**
 * Additional service asset bundle.
 */
class AdditionalServiceAssets extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/pages/additional-service/style.css',
        'css/pages/additional-service/bootstrap.min.css',
        'css/owl-carousel/owl.carousel.min.css',
        'css/owl-carousel/owl.theme.default.min.css',
    ];
    public $js = [
        'js/tour/plugins.js',
        'js/owl-carousel/owl.carousel.min.js',
        'js/pages/additional-service/script.js',
    ];
    public $depends = [
        AppAsset::class,
    ];
}
