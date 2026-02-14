<?php

namespace frontend\assets\template_first;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class TourSearchAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/tour/plugins.css',
        'css/tour/modal.css',
        'css/template_first/fonts.css',
        'css/fontawesome/all.min.css',
        'css/template_first/lib/select2.min.css',
        'css/template_first/style-search-tours.css',
        'css/template_first/popup.css',
        'css/calendar/main.css',
        'css/template_first/form-tour.css?t=14880',
        'css/owl-carousel/owl.carousel.min.css',
        'css/owl-carousel/owl.theme.default.min.css',
        'css/slick/slick.css',
        'css/slick/slick-theme.css',
        'css/tour/tour-search-rebrand.css',
    ];
    public $js = [
        'js/tour/plugins.js',
        'js/template_first/lib/select2.min.js',
        'js/owl-carousel/owl.carousel.min.js',
        'js/template_first/main.js',
        'js/_calendar.js',
        'js/template_first/form-tour.js',
        'js/template_first/form-tour-filter.js',
        'js/tour/tour-modal.js',
        'js/slick/slick.min.js'
    ];
    public $depends = [

    ];
}
