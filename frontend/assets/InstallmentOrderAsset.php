<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class InstallmentOrderAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/installment/bootstrap.min.css',
        'css/installment/style.css',
        'css/installment/responsive.css',
        'css/installment/animation.css',
    ];
    public $js = [
        'js/installment/bootstrap.min.js',
        'js/installment/custom.js',
        'js/template_first/main.js',
    ];
    public $depends = [
        'yii\web\JqueryAsset'
    ];
}
