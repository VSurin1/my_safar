<?php

namespace backend\assets\UserDocs;

use yii\web\AssetBundle;

/**
 * User docs backend application asset bundle.
 */
class UserDocsAsset extends AssetBundle
{
    public $css = [
        'css/user-docs/main.css'
    ];
    public $js = [];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}