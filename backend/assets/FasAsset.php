<?php

namespace backend\assets;

use yii\web\AssetBundle;

class FasAsset extends AssetBundle
{
    public $sourcePath = '@vendor/components/font-awesome';
    public $css = [
        'css/all.css',
    ];
    public $js = [];
    public $depends = [];
}
