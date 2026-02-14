<?php

use partners\frontend\assets\LoginAsset;
use yii\helpers\Html;

/** @var \yii\web\View $this */
/** @var string $content */

LoginAsset::register($this);
?>
<!doctype html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="/images/favicon-32x32.png" type="image/png" />

    <?php $this->head() ?>

    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body class="bg-theme bg-theme2">
<?php $this->beginBody() ?>

<div class="wrapper">
    <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
        <div class="container-fluid">
            <?= $content ?>
        </div>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();