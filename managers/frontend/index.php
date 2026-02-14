<?php

if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === "off") {
    $location = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . $location);
    exit;
}

error_reporting(E_ALL & ~E_NOTICE);
require  dirname(__DIR__, 3) . '/vendor/autoload.php';
require dirname(__DIR__, 3) . '/common/helpers/EnvHelper.php';
common\helpers\EnvHelper::load();

if (getenv('APP_ENV') != 'prod') {
    defined('YII_DEBUG') or define('YII_DEBUG', true);
    defined('YII_ENV') or define('YII_ENV', 'dev');
} else {
    defined('YII_ENV') or define('YII_ENV', 'prod');
}

require dirname(__DIR__, 3) . '/vendor/yiisoft/yii2/Yii.php';
require dirname(__DIR__, 3) . '/common/config/bootstrap.php';
require dirname(__DIR__) . '/config/bootstrap.php';

$config = yii\helpers\ArrayHelper::merge(
    require dirname(__DIR__, 3) . '/common/config/main.php',
    require dirname(__DIR__, 3) . '/common/config/main-local.php',
    require dirname(__DIR__) . '/config/main.php',
    require dirname(__DIR__) . '/config/main-local.php'
);

(new yii\web\Application($config))->run();

if (getenv('APP_ENV') == 'prod') {
    yii::$app->log->targets['debug'] = null;
}
