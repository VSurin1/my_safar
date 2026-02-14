<?php

use frontend\assets\template_first\ExcursionAsset;
use frontend\assets\template_first\ExcursionIndexAsset;
use frontend\widgets\popup\ExcursionPopup;
use yii\helpers\Html;

/* @var $this \yii\web\View */
/* @var $content string */

ExcursionIndexAsset::register($this);

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link rel="stylesheet" href="/css/excursion/index/style.css" media="all">
    <link rel="stylesheet" href="/css/excursion/index/style1.css" media="all">
    <style>
        .popupBack .popup {
            top: initial;
            left: initial;
            transform: none;
            font-size: 14px;
            font-family: 'Roboto';
        }
        .popupPage .popup {
            position: fixed !important;
        }
    </style>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>

<div class="excursion-container">
    <?= $content ?>
</div>

<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/_footer') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
