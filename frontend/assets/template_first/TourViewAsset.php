<?php

namespace frontend\assets\template_first;

use yii\web\AssetBundle;
use frontend\assets\AppAsset;

/**
 * Main frontend application asset bundle.
 */
class TourViewAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [

    ];
    public $js = [

    ];
    public $depends = [
        AppAsset::class,
    ];
}
