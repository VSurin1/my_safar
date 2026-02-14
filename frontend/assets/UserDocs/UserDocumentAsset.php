<?php

namespace frontend\assets\UserDocs;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class UserDocumentAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/user/fontawesome.css',
        'css/user/icofont.css',
        'css/user/themify.css',
        'css/user/flag-icon.css',
        'css/user/feather-icon.css',
        'css/user/jkanban.css',
        'css/user/dropzone.css',
        'css/user/style.css',
        'css/user/bootstrap.css',
        'css/user/color-1.css',
        'css/user/responsive.css',
        'css/user/select2.css',
    ];
    public $js = [
        'js/user/select2/select2.full.min.js',
        'js/user/select2/select2-custom.js',
        'js/user/dropzone/dropzone.js',
        'js/user/dropzone/dropzone-script.js',
        'js/user/tooltip-init.js',
        'js/user/jkanban/jkanban.js',
        'js/user/jkanban/custom.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
