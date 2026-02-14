<?php

$exception = Yii::$app->errorHandler->exception;

if (!empty($exception->statusCode) && $exception->statusCode === 404) {
    echo $this->render('error/404.php');
} else {
    Yii::$app->layout = 'template_prevention/main';
    echo $this->render('error/prevention.php');
}
