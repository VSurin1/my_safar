<?php


namespace frontend\assets;


use yii\web\AssetBundle;

class FormStylerAsset extends AssetBundle
{
    public $sourcePath = '@bower/jquery.form-styler/dist';
    public $js = [
        'jquery.formstyler.js'
    ];
    public $css = [
        'jquery.formstyler.css',
        'jquery.formstyler.theme.css',
    ];
    public $depends = [
        AppAsset::class,
    ];
}