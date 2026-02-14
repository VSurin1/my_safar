<?php


namespace frontend\assets;


use kartik\select2\Select2Asset;
use kartik\select2\ThemeDefaultAsset;
use kartik\time\TimePickerAsset;
use yii\web\AssetBundle;

class TransferAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'https://use.fontawesome.com/releases/v5.3.1/css/all.css',
    ];
    public $js = [
        'js/transfer.js'
    ];
    public $depends = [
        Select2Asset::class,
        ThemeDefaultAsset::class,
        TimePickerAsset::class,
    ];
}