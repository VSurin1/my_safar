<?php

use frontend\assets\template_first\ExcursionAsset;
use frontend\widgets\popup\ExcursionPopup;
use yii\helpers\Html;

/* @var $this \yii\web\View */
/* @var $content string */


ExcursionAsset::register($this);

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="/css/excursion/style.css" media="all">
    <!-- <link rel="stylesheet" href="/css/excursion/style1.css" media="all"> -->
    <link rel="stylesheet" href="/css/excursion/form/style.css" media="all">
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>

<?= $content ?>

<?= ExcursionPopup::widget() ?>

<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/_footer') ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
