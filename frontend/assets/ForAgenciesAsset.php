<?php


namespace frontend\assets;


use yii\bootstrap4\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\bootstrap4\BootstrapAsset;

class ForAgenciesAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
    ];
    public $js = [
        'js/for-agencies.js',
    ];
    public $depends = [
        BootstrapAsset::class,
        BootstrapPluginAsset::class,
    ];
}