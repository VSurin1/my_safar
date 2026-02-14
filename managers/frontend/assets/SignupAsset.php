<?php

namespace managers\frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class SignupAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plugins/simplebar/css/simplebar.css',
        'plugins/perfect-scrollbar/css/perfect-scrollbar.css',
        'plugins/metismenu/css/metisMenu.min.css',
        'plugins/select2/css/select2.min.css',
        'plugins/select2/css/select2-bootstrap4.css',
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
        'plugins/select2/js/select2.min.js',
        'js/layout.register.js',
        'js/app.js',
    ];
    public $depends = [];
}
