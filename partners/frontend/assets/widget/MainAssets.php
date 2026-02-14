<?php

namespace partners\frontend\assets\widget;

use yii\web\AssetBundle;

/**
 *  MainAssets frontend application asset bundle.
 */
class MainAssets extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [

    ];
    public $js = [
        'js/pages/widget/admin/widget.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
