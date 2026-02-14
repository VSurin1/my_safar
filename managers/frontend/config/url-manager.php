<?php

use frontend\components\PageUrlRule;

$paramsL = array_merge(
    require __DIR__ . '/params.php'
);

return [
    'class' => frontend\components\languageUrlManager\UrlManager::class,
    'hostInfo' => getenv('APP_MANAGER_FRONT_URL'),
    'defaultLanguage' => $paramsL['defaultLanguage'],
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'existsLanguageSubdomain' => false,
    'suffix' => '/',
    'normalizer' => [
        'class' => 'yii\web\UrlNormalizer',
    ],
    'rules' => [
        '/' => 'statistic/index',
        '<controller:\w+>/<action:\w+>/' => '<controller>/<action>',
        [
            'class' => PageUrlRule::class,
        ],
    ],
];