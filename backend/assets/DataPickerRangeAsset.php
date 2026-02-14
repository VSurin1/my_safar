<?php

namespace backend\assets;

use yii\web\AssetBundle;

class DataPickerRangeAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css',
    ];
    public $js = [
        'https://cdn.jsdelivr.net/momentjs/latest/moment.min.js',
        'https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js',
    ];
    public $depends = [
        AppAsset::class,
    ];
}
