<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class UserAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/template_first/popup.css',
        'css/calendar/calendar.css',
        'css/calendar/main.css',
    ];
    public $js = [
        'https://cdn.jsdelivr.net/npm/admin-lte@3.1/dist/js/adminlte.min.js',
        'https://getbootstrap.com/docs/4.4/dist/js/bootstrap.bundle.min.js',
        'https://cdnjs.cloudflare.com/ajax/libs/malihu-custom-scrollbar-plugin/3.1.5/jquery.mCustomScrollbar.min.js',
        'https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js',
        'js/adminlt-user.js',
        'js/adminlt-user-_calendar.js',
        'js/_calendar.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
