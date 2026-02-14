<?php


namespace backend\assets;


use kartik\select2\Select2Asset;
use kartik\select2\ThemeDefaultAsset;
use yii\web\AssetBundle;

class TransferAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [];
    public $js = [
        'js/transfer.js'
    ];
    public $depends = [
        Select2Asset::class,
        ThemeDefaultAsset::class,
        AppAsset::class,
        SortableAsset::class,
    ];
}