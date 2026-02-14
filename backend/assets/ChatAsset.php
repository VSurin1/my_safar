<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Chat backend application asset bundle.
 */
class ChatAsset extends AssetBundle
{
    public $css = [
        'css/chat.css'
    ];
    public $js = [
        'js/chat.js'
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}