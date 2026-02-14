<?php

namespace partners\frontend\assets;

use yii\web\AssetBundle;

/**
 * TourCoreAssets frontend application asset bundle.
 */
class TourCoreAssets extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'plugins/notifications/css/lobibox.min.css',
    ];
    public $js = [
        'plugins/notifications/js/lobibox.min.js',
        'plugins/notifications/js/notifications.min.js',
        'plugins/notifications/js/notification-custom-script.js',
        'js/pages/tour-core.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
