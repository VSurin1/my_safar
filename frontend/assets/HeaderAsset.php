<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class HeaderAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        '/css/fontawesome/all.min.css',
        '/css/main-header.css?t=14880',
        '/css/other-language-style.css',
        '/css/tour/rebrand-header.css'
    ];
    public $cssOptions = [
        'preload' => 'true',
        'as' => 'style',
    ];
    public $js = [
        'https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/0.9.0/jquery.mask.min.js',
        'js/header/header.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
