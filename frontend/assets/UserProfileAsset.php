<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class UserProfileAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        //'css/user/header.css',
        'css/user/fontawesome.css',
        'css/user/icofont.css',
        'css/user/themify.css',
        'css/user/flag-icon.css',
        'css/user/feather-icon.css',
        'css/user/animate.css',
        'css/user/chartist.css',
        'css/user/date-picker.css',
        'css/user/prism.css',
        'css/user/vector-map.css',
        'css/user/style.css',
        'css/user/color-1.css',
        'css/user/responsive.css',
        'css/user/new-responsive.css'
    ];
    public $js = [
        'https://getbootstrap.com/docs/4.4/dist/js/bootstrap.bundle.min.js',
        'js/user/icons/feather-icon/feather.min.js',
        'js/user/icons/feather-icon/feather-icon.js',
        'js/user/sidebar-menu.js',
        'js/user/config.js',
        'js/user/bootstrap/popper.min.js',
        'js/user/bootstrap/bootstrap.min.js',
        'js/user/chart/chartist/chartist.js',
        'js/user/chart/chartist/chartist-plugin-tooltip.js',
        'js/user/chart/knob/knob.min.js',
        'js/user/chart/knob/knob-chart.js',
        'js/user/chart/apex-chart/apex-chart.js',
        'js/user/chart/apex-chart/stock-prices.js',
        'js/user/prism/prism.min.js',
        'js/user/clipboard/clipboard.min.js',
        'js/user/counter/jquery.waypoints.min.js',
        'js/user/counter/jquery.counterup.min.js',
        'js/user/counter/counter-custom.js',
        'js/user/custom-card/custom-card.js',
        'js/user/notify/bootstrap-notify.min.js',
        'js/user/vector-map/jquery-jvectormap-2.0.2.min.js',
        'js/user/vector-map/map/jquery-jvectormap-world-mill-en.js',
        'js/user/vector-map/map/jquery-jvectormap-us-aea-en.js',
        'js/user/vector-map/map/jquery-jvectormap-uk-mill-en.js',
        'js/user/vector-map/map/jquery-jvectormap-au-mill.js',
        'js/user/vector-map/map/jquery-jvectormap-chicago-mill-en.js',
        'js/user/vector-map/map/jquery-jvectormap-in-mill.js',
        'js/user/vector-map/map/jquery-jvectormap-asia-mill.js',
        'js/user/dashboard/default.js',
        'js/user/notify/index.js',
        'js/user/datepicker/date-picker/datepicker.js',
        'js/user/datepicker/date-picker/datepicker.en.js',
        'js/user/datepicker/date-picker/datepicker.custom.js',
        'js/user/script.js',
        'js/template_first/main.js',
        'js/_calendar.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
        'frontend\assets\HeaderAsset'
    ];
}
