<?php

namespace frontend\assets\UserDocs;

use yii\web\AssetBundle;

/**
 * User docs backend application asset bundle.
 */
class UserDocsAsset extends AssetBundle
{
    public $css = [
        'css/user-docs/main.css',
        'css/user/bootstrap.css',
    ];
    public $js = [];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}