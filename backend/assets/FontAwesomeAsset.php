<?php

namespace backend\assets;

use yii\web\AssetBundle;

class FontAwesomeAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        '/theme/dushboard/assets/css/font-awesome.css',
    ];
    public $js = [

    ];
    public $depends = [

    ];
}
