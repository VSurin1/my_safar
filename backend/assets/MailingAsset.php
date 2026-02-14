<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Mailing backend application asset bundle.
 */
class MailingAsset extends AssetBundle
{
    public $css = [
        'css/mailing.css'
    ];
    public $js = [
        'js/mailing.js'
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}