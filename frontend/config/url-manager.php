<?php

use frontend\components\PageUrlRule;

$paramsL = array_merge(
    require __DIR__ . '/params.php'
);

return [
    'class' => frontend\components\languageUrlManager\UrlManager::class,
    'hostInfo' => getenv('APP_FRONT_URL'),
    'languages' => function () {
        return Yii::$app->languagesDispatcher->languages;
    },
    'defaultLanguage' => $paramsL['defaultLanguage'],
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'existsLanguageSubdomain' => false,
    'suffix' => '/',
    'normalizer' => [
        'class' => 'yii\web\UrlNormalizer',
    ],
    'rules' => [
        '/' => 'site/index',
        '<language:([a-zA-Z-]{2,5})?>/<controller:[\w-]+>/<action:[\w-]+>' => '<controller>/<action>',
        [
            'class' => PageUrlRule::class,
        ],
        'hotels/prepare-order-price' => 'hotels/prepare-order-price',
        'hotels/order' => 'hotels/order',
        'hotels/<hotel:[\w-]+>/rooms/<room:[\w-]+>' => 'hotels/room',
        'hotels/<hotel:[\w-]+>/rooms' => 'hotels/rooms',
        'hotels/<hotel:[\w-]+>' => 'hotels/show',
        'hotels/table-roms/<hotelId:\d+>' => 'hotels/table-roms',
        'hotels' => 'hotels/index',
        'blog/<slug>' => 'blog/view',
    ],
];