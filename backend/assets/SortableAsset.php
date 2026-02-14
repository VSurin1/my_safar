<?php


namespace backend\assets;


use yii\web\AssetBundle;

class SortableAsset extends AssetBundle
{
    public $sourcePath = '@npm/html5sortable';

    public $js = [
        'dist/html5sortable.min.js'
    ];
}