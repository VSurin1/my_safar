<?php

use common\models\RBAC;
use yii\web\UrlManager;

$params = array_merge(
    require __DIR__ . '/../../common/config/translate.php',
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

$frontCache = require __DIR__ . '/../../frontend/config/cache.php';
$urlManagerFrontendSrc = require __DIR__ . '/../../frontend/config/url-manager.php';

$urlManagerFrontend = [
    'class' => UrlManager::class,
    'enablePrettyUrl' => $urlManagerFrontendSrc['enablePrettyUrl'],
    'showScriptName' => $urlManagerFrontendSrc['showScriptName'],
    'suffix' => $urlManagerFrontendSrc['suffix'],
    'normalizer' => $urlManagerFrontendSrc['normalizer'],
    'rules' => $urlManagerFrontendSrc['rules'],
    'hostInfo' => $urlManagerFrontendSrc['hostInfo'],
];

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'defaultRoute' => 'site/index',
    'controllerMap' => [
        'elfinder' => [
            'class' => mihaildev\elfinder\Controller::class,
            'access' => ['@'], //глобальный доступ к фаил менеджеру @ - для авторизорованных , ? - для гостей , чтоб открыть всем ['@', '?']
            'disabledCommands' => ['netmount'], //отключение ненужных команд https://github.com/Studio-42/elFinder/wiki/Client-configuration-options#commands
            'roots' => [
                [
                    'baseUrl'=>'@web/uploads/custom',
                    'basePath'=>'@webroot/uploads/custom',
                    'name' => 'Загрузки'
                ],
            ],
        ]
    ],
    'modules' => [
        'settings' => [
            'class' => 'pheme\settings\Module',
            'accessRoles' => [RBAC::PERMISSION_MANAGE_SETTINGS],
        ],
        'rbac' => [
            'class' => 'yii2mod\rbac\Module',
            'as access' => [
                'class' => yii2mod\rbac\filters\AccessControl::class,
                'rules' => [
                    [
                        'allow' => false,
                        'controllers' => ['rbac/route']
                    ],
                    [
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_MANAGE_RBAC],
                    ],
                ]
            ],
        ],
        'gridview' => [
            'class' => kartik\grid\Module::class
        ]
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'frontCache' => $frontCache,
        'settings' => [
            'class' => 'pheme\settings\components\Settings',
            'frontCache' => 'frontCache',
        ],
        'i18n' => [
            'translations' => [
                'yii2mod.rbac' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@yii2mod/rbac/messages',
                ],
            ],
        ],
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => 'backend\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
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
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'hostInfo' => getenv('APP_BACK_URL'),
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'rbac/users/<action:(index|view)>' => 'rbac/assignment/<action>',
                'mailing/<action>' => 'mailing/mailing/<action>',
            ],
        ],
        'urlManagerFrontend' => $urlManagerFrontend,
        'assetManager' => [
            'class' => 'yii\web\AssetManager',
            'forceCopy' => true,
        ]
    ],
    'params' => $params,
];
