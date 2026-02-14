<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class BlogAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/blog/style.css',
        'css/blog/widgets.css',
        'css/blog/responsive.css',
    ];
    public $js = [
        'js/blog/vendor/modernizr-3.5.0.min.js',
        'js/blog/vendor/bootstrap.min.js',
        'js/blog/vendor/jquery.slicknav.js',
        'js/blog/vendor/slick.min.js',
        'js/blog/vendor/wow.min.js',
        'js/blog/vendor/jquery.scrollUp.min.js',
        'js/blog/vendor/jquery.theia.sticky.js',
        'js/blog/main.js',
        'js/template_first/main.js',
    ];
    public $depends = [
        
    ];
}
