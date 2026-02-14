<?php

namespace backend\assets\dashboard;

use backend\assets\FasAsset;
use backend\assets\FontAwesomeAsset;
use dmstr\web\AdminLteAsset;
use yii\web\AssetBundle;

/**
 * Main dashboard application asset bundle.
 */
class DashboardAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        '/theme/dushboard/assets/vendors/mdi/css/materialdesignicons.min.css',
        '/theme/dushboard/assets/vendors/css/vendor.bundle.base.css',
        '/theme/dushboard/assets/vendors/jvectormap/jquery-jvectormap.css',
        '/theme/dushboard/assets/vendors/flag-icon-css/css/flag-icon.min.css',
        '/theme/dushboard/assets/vendors/owl-carousel-2/owl.carousel.min.css',
        '/theme/dushboard/assets/vendors/owl-carousel-2/owl.theme.default.min.css',
        '/theme/dushboard/assets/vendors/owl-carousel-2/owl.theme.default.min.css',
        'css/site.css',
        '/theme/dushboard/assets/css/style.css',
    ];
    public $js = [
        '/theme/dushboard/assets/vendors/almasaeed2010/adminlte/dist/js/adminlte.min.js',
        '/theme/dushboard/assets/vendors/js/vendor.bundle.base.js',
        '/theme/dushboard/assets/vendors/chart.js/Chart.min.js',
        '/theme/dushboard/assets/vendors/progressbar.js/progressbar.min.js',
        '/theme/dushboard/assets/vendors/jvectormap/jquery-jvectormap.min.js',
        '/theme/dushboard/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js',
        '/theme/dushboard/assets/vendors/owl-carousel-2/owl.carousel.min.js',
        '/theme/dushboard/assets/js/off-canvas.js',
        '/theme/dushboard/assets/js/hoverable-collapse.js',
        '/theme/dushboard/assets/js/misc.js',
        '/theme/dushboard/assets/js/settings.js',
        '/theme/dushboard/assets/js/todolist.js',
        '/theme/dushboard/assets/js/dashboard.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        AdminLteAsset::class,
        FontAwesomeAsset::class,
        FasAsset::class
    ];
}
