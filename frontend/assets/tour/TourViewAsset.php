<?php

namespace frontend\assets\tour;

use yii\web\AssetBundle;
use frontend\assets\AppAsset;

/**
 * Main frontend application asset bundle.
 */
class TourViewAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap',
        'css/tour/fonts/material-icon.css',
        'css/tour/fonts/fontawesome.css',
        'css/tour/fonts/ff-1.css',
        'css/tour/leaflet.css',
        'css/tour/plugins.css',
        'css/tour/style.css',
        'css/tour/tour-view-rebrand.css'
    ];
    public $js = [
        'js/tour/leaflet.js',
        'js/tour/plugins.js',
        'js/tour/app.js',
        'js/template_first/main.js',
        'js/tour/tour-view-rebrand.js',
    ];
    public $depends = [
        AppAsset::class,
    ];
}
