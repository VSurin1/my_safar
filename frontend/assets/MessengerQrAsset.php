<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * User frontend application asset bundle.
 */
class MessengerQrAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/common/qr-modal.css',
    ];
    public $js = [
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
