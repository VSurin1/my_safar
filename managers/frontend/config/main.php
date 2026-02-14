<?php

$params = array_merge(
    require dirname(__DIR__, 3) . '/common/config/translate.php',
    require dirname(__DIR__, 3) . '/common/config/params.php',
    require dirname(__DIR__, 3) . '/common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

$cache = require __DIR__ . '/cache.php';
$urlManager = require __DIR__ . '/url-manager.php';

return [
    'id' => 'app-frontend',
    'sourceLanguage' => 'ru',
    'language' => $params['defaultLanguage'],
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'managers\frontend\controllers',
    'components' => [
        'cache' => $cache,
        'request' => [
            'csrfParam' => '_csrf-partners',
            'enableCsrfValidation' => false,
        ],
        'user' => [
            'identityClass' => 'managers\frontend\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
            'loginUrl' => ['auth/login'],
        ],
        'session' => [
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'auth/error',
        ],
        'urlManager' => $urlManager,
    ],
    'params' => $params,
];
