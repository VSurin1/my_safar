<?php

namespace partners\frontend\assets;

use yii\web\AssetBundle;

/**
 *  SiteAssets frontend application asset bundle.
 */
class SiteAssets extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [

    ];
    public $js = [
        'js/pages/site.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
