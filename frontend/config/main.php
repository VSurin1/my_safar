<?php

use common\models\Language;
use frontend\components\languagesDispatcher\handlers\QueryParamHandler;

$params = array_merge(
    require __DIR__ . '/../../common/config/translate.php',
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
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
    'bootstrap' => ['log', 'geo', 'languagesDispatcher', 'basket'],
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'cache' => $cache,
        'settings' => [
            'class' => 'pheme\settings\components\Settings',
        ],
        'geo' => [
            'class' => frontend\components\geo\Geo::class,
        ],
        'basket' => [
            'class' => frontend\components\basket\Basket::class,
        ],
        'geoip' => [
            'class' => lysenkobv\GeoIP\GeoIP::class
        ],
        'languagesDispatcher' => [
            'class' => cetver\LanguagesDispatcher\Component::class,
            'appendSetLanguageHandler' => false,
            'languages' => function () {
                return Language::find()->select('code')->column();
            },
            'handlers' => [
                [
                    'class' => QueryParamHandler::class,
                ],
                [
                    'class' => cetver\LanguagesDispatcher\handlers\CookieHandler::class,
                ],
            ],
        ],
        'i18n' => [
            'translations' => [
                'app' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@frontend/messages',
                    'sourceLanguage' => 'ru-RU',
                    'forceTranslation' => true,
                ],
            ]
        ],
        'request' => [
            'csrfParam' => '_csrf-frontend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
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
            'errorAction' => 'site/error',
        ],
        'urlManager' => $urlManager,
        'assetManager' => [
            'class' => 'yii\web\AssetManager',
            'forceCopy' => true,
        ]
    ],
    'container' => [
        'definitions' => [
            yii\widgets\LinkPager::class => yii\bootstrap4\LinkPager::class,
        ],
    ],
    'on ' . yii\web\Application::EVENT_BEFORE_ACTION => function ($event) {
        $session = Yii::$app->session;
        $lang = $session->get('lang');
        if ($lang) {
            Yii::$app->language = $lang . '-' . strtoupper($lang);
        }
    },
    'params' => $params,
];
