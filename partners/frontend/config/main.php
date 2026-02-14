<?php

use common\models\Language;
use frontend\components\languagesDispatcher\handlers\QueryParamHandler;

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
    'controllerNamespace' => 'partners\frontend\controllers',
    'modules' => [
        'gridview' => [
            'class' => kartik\grid\Module::class
        ],
    ],
    'components' => [
        'cache' => $cache,
        'request' => [
            'enableCsrfValidation' => false,
            'csrfParam' => '_csrf-partner',
        ],
        'user' => [
            'identityClass' => 'partners\frontend\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
            'loginUrl' => ['auth/login'],
        ],
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
            'defaultRoles' => ['guest'],
            'itemTable' => '{{%pa_auth_item}}',
            'itemChildTable' => '{{%pa_auth_item_child}}',
            'assignmentTable' => '{{%pa_auth_assignment}}',
            'ruleTable' => '{{%pa_auth_rule}}',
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

