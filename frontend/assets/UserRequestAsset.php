<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class UserRequestAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/user/datatables.css',
        'css/user/owlcarousel.css',
        'css/user/rating.css',
    ];
    public $js = [
        'js/user/datatable/datatables/jquery.dataTables.min.js',
        'js/user/rating/jquery.barrating.js',
        'js/user/rating/rating-script.js',
        'js/user/owlcarousel/owl.carousel.js',
        'js/user/ecommerce.js',
        'js/user/product-list-custom.js',
        'js/user/popover-custom.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
