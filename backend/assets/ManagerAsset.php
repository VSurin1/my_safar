<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Manager backend application asset bundle.
 */
class ManagerAsset extends AssetBundle
{
    public $css = [
        'css/user.css'
    ];
    public $js = [
        'js/user.js'
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}