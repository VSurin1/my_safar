<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class TourResultsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/tour-results.css'
    ];
    public $js = [
        'js/tour-results.js'
    ];
    public $depends = [
        AppAsset::class,
        FormStylerAsset::class,
    ];
}
