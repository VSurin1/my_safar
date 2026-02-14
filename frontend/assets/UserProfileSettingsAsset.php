<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class UserProfileSettingsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/user/fontawesome.css',
        'css/user/icofont.css',
        'css/user/themify.css',
        'css/user/flag-icon.css',
        'css/user/feather-icon.css',
        'css/user/date-picker.css',
        'css/user/select2.css',
        'css/user/dropzone.css',
        'css/user/style.css',
        'css/user/color-1.css',
        'css/user/responsive.css',
    ];
    public $js = [
        'js/user/dropzone/dropzone.js',
        'js/user/dropzone/dropzone-script.js',
        'js/user/select2/select2.full.min.js',
        'js/user/select2/select2-custom.js',
        'js/user/settings/settings.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
