<?php

namespace managers\frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class MainAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plugins/simplebar/css/simplebar.css',
        'plugins/perfect-scrollbar/css/perfect-scrollbar.css',
        'plugins/metismenu/css/metisMenu.min.css',
        'plugins/datatable/css/dataTables.bootstrap5.min.css',
        'css/pace.min.css',
        'css/bootstrap.min.css',
        'css/app.css',
        'css/icons.css',
    ];
    public $js = [
        'js/bootstrap.bundle.min.js',
        'plugins/simplebar/js/simplebar.min.js',
        'plugins/metismenu/js/metisMenu.min.js',
        'plugins/perfect-scrollbar/js/perfect-scrollbar.js',
        'plugins/datatable/js/jquery.dataTables.min.js',
        'plugins/datatable/js/dataTables.bootstrap5.min.js',
        'plugins/apexcharts-bundle/js/apexcharts.min.js',
        'js/dataTables.js',
        'js/index.js',
        'js/app.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}
