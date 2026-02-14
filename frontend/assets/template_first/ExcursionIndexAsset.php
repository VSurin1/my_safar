<?php

namespace frontend\assets\template_first;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class ExcursionIndexAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/excursion/popup.css',
    ];

    public $js = [
        'https://code.jquery.com/jquery-3.5.1.min.js',
        'js/template_first/lib/select2.min.js',
        'js/lib/slick.min.js',
        'js/template_first/main.js',
        'https://unpkg.com/swiper/swiper-bundle.min.js',
        'js/excursion/script.js',
        'js/excursion/custom.js',
    ];

    public $depends = [

    ];
}
