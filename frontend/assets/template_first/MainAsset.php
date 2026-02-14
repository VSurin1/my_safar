<?php

namespace frontend\assets\template_first;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class MainAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/template_first/fonts.css',
        ['css/fontawesome/all.min.css', 'preload' => 'true', 'as' => 'style'],
        'css/template_first/lib/select2.min.css',
        ['css/template_first/style.css', 'preload' => 'true', 'as' => 'style'],
        'css/template_first/popup.css',
        'css/calendar/main.css',
        'css/switch/style.css',
        'css/template_first/basket.css',
        'css/template_first/datepicker/datepicker.min.css',
    ];
    public $js = [
        'js/template_first/lib/select2.min.js',
        'js/lib/slick.min.js',
        'js/template_first/main.js',
        'js/switch/script.js',
        'js/template_first/datepicker/datepicker-full.min.js',
        'js/template_first/datepicker/language.js'
    ];
    public $depends = [

    ];
}
