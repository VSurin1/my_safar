<?php

namespace frontend\assets;


use yii\bootstrap4\BootstrapAsset;
use yii\bootstrap4\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * Main frontend application asset bundle.
 */
class HomePageAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
    ];
    public $js = [
        'js/main-page.js'
    ];
    public $depends = [
        YiiAsset::class,
        BootstrapAsset::class,
        FormStylerAsset::class,
        BootstrapPluginAsset::class
    ];
}
