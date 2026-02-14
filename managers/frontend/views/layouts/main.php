<?php

use common\widgets\AlertSimple;
use managers\frontend\assets\MainAsset;
use yii\helpers\Html;

/** @var \yii\web\View $this */
/** @var string $content */

MainAsset::register($this);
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
<body class="bg-theme bg-theme2">
<?php $this->beginBody() ?>

<div class="wrapper">
    <?= $this->render('_sidebar') ?>
    <?= $this->render('_header') ?>
    <div class="page-wrapper">
        <div class="page-content">
            <?= AlertSimple::widget() ?>
            <?= $content ?>
        </div>
    </div>
    <div class="overlay toggle-icon"></div> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();