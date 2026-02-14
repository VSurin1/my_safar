<?php

namespace templates\first\assets;

use yii\web\AssetBundle;

class MainAsset extends AssetBundle
{
    public $sourcePath = '@templates/first/src';

    public $css = [
        'css/owl-carousel/owl.carousel.min.css',
        'css/owl-carousel/owl.theme.default.min.css',
        'css/style.css',
        'css/full-search-form.css',
        'css/button.css',
        'css/form.css',
        'css/rebrand.css'
    ];

    public $js = [
        'js/owl-carousel/owl.carousel.min.js',
        'https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/0.9.0/jquery.mask.min.js',
        'js/_full-search-form.js',
        'js/_filter.js',
        'js/excursion_filter.js',
        'js/hotel_filter.js',
        'js/transfer__filter.js',
        'js/visa_filter.js',
        'js/avia_filter.js',
        'js/form.js',
        'js/header.js',
        'js/chart/chart.min.js'
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'frontend\assets\template_first\MainAsset'
    ];
}
