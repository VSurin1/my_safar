<?php

namespace backend\assets;

use conquer\momentjs\MomentjsAsset;
use kartik\depdrop\DepDropAsset;
use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class TourAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = [
        'js/tour.js'
    ];
    public $depends = [
        MomentjsAsset::class,
        DepDropAsset::class,
    ];
}
