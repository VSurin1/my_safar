<?php

namespace frontend\components\behaviors;

use Yii;
use yii\base\Behavior;

class BootstrapBehavior extends Behavior
{
    public function clearAssets()
    {
        Yii::$app->assetManager->bundles = [
            'yii\bootstrap4\BootstrapPluginAsset' => [
                'js'=>[]
            ],
            'yii\bootstrap4\BootstrapAsset' => [
                'css' => []
            ],

            'kartik\select2\Select2Asset' => [
                'css' => []
            ],
            'kartik\select2\ThemeDefaultAsset' => [
                'css' => []
            ],
        ];
    }
}