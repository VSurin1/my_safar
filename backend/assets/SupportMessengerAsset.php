<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * SupportMessengerAsset backend application asset bundle.
 */
class SupportMessengerAsset extends AssetBundle
{
    public $css = [

    ];
    public $js = [
        'js/support_messenger.js?v=1.0.1'
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}