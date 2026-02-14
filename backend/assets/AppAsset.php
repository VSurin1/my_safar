<?php

namespace backend\assets;

use dmstr\web\AdminLteAsset;
use yii\web\AssetBundle;
use Yii;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public function __construct()
    {
        $this->js = array_merge(
            $this->js,
            [Yii::$app->params['frontSite'] . '/js/order-conversations.js']
        );
    }

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
        'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css',
    ];
    public $js = [
        'js/common.js',
        'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        AdminLteAsset::class,
        FasAsset::class
    ];
}
