<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class UserChatAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/user/fontawesome.css',
        'css/user/icofont.css',
        'css/user/themify.css',
        'css/user/flag-icon.css',
        'css/user/feather-icon.css',
        'css/user/style.css',
        'css/user/color-1.css',
        'css/user/responsive.css',
    ];
    public $js = [
        'js/user/fullscreen.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
