<?php

namespace yii2mod\rbac;

use yii\web\AssetBundle;

/**
 * Class RbacManagerAsset
 *
 * @package yii2mod\rbac
 */
class RbacManagerAsset extends AssetBundle
{
    /**
     * @var string
     */
    public $sourcePath = '@vendor/yii2mod/yii2-rbac/assets';

    /**
     * @var array
     */
    public $js = [
        'js/rbac-manager.js',
    ];

    public $css = [
        'css/rbac.css',
    ];

    /**
     * @var array
     */
    public $depends = [
        'yii\web\YiiAsset',
    ];
}
