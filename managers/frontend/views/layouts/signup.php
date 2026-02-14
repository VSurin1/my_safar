<?php

use managers\frontend\assets\SignupAsset;
use yii\helpers\Html;

/** @var \yii\web\View $this */
/** @var string $content */

SignupAsset::register($this);
?>

<?php $this->beginPage() ?>
<!doctype html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <!-- Required meta tags -->
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="/images/favicon-32x32.png" type="image/png" />

    <?php $this->head() ?>

    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body class="bg-theme bg-theme2  pace-done" style="background: #2575bf;">
<?php $this->beginBody() ?>

<div class="wrapper">
    <?= $content ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();