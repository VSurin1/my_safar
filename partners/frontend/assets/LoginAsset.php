<?php

namespace partners\frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class LoginAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plugins/simplebar/css/simplebar.css',
        'plugins/perfect-scrollbar/css/perfect-scrollbar.css',
        'plugins/metismenu/css/metisMenu.min.css',
        'css/pace.min.css',
        'css/bootstrap.min.css',
        'css/app.css',
        'css/icons.css',
    ];
    public $js = [
        'js/bootstrap.bundle.min.js',
        'js/jquery.min.js',
        'plugins/simplebar/js/simplebar.min.js',
        'plugins/metismenu/js/metisMenu.min.js',
        'plugins/perfect-scrollbar/js/perfect-scrollbar.js',
        'js/login.js',
        'js/app.js',
    ];
    public $depends = [];
}
