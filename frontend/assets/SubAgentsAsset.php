<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class SubAgentsAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/subagents/fontawesome.css',
        'css/subagents/icofont.css',
        'css/subagents/themify.css',
        'css/subagents/flag-icon.css',
        'css/subagents/feather-icon.css',
        'css/subagents/select2.css',
        'css/subagents/sweetalert2.css',
        'css/subagents/style.css',
        'css/subagents/color-1.css',
        'css/subagents/responsive.css',
        'css/subagents/other-style.css',
        'css/user/new-responsive.css'
    ];
    public $js = [
        'https://getbootstrap.com/docs/4.4/dist/js/bootstrap.bundle.min.js',
        'js/subagents/icons/feather-icon/feather.min.js',
        'js/subagents/icons/feather-icon/feather-icon.js',
        'js/subagents/sidebar-menu.js',
        'js/subagents/config.js',
        'js/subagents/bootstrap/popper.min.js',
        'js/subagents/bootstrap/bootstrap.min.js',
        'js/subagents/notify/bootstrap-notify.min.js',
        'js/subagents/sweet-alert/sweetalert.min.js',
        'js/subagents/select2/select2.full.min.js',
        'js/subagents/select2/select2-custom.js',
        'js/subagents/form-validation-custom.js',
        'js/subagents/bookmark/jquery.validate.min.js',
        'js/subagents/contacts/custom.js',
        'js/subagents/script.js',
        'js/template_first/main.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
        'frontend\assets\HeaderAsset'
    ];
}
