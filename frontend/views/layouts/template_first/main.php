<?php

use common\models\favicon\Favicon;
use yii\bootstrap4\Html;
use yii\web\View;
use frontend\widgets\Messenger;
use frontend\widgets\Alert;
use frontend\widgets\Review;
use frontend\widgets\login\Login;
use frontend\widgets\registry\Registry;
use frontend\widgets\recoverPassword\RecoverPassword;
use frontend\widgets\aboutUsPopup\AboutUsPopup;
use frontend\widgets\popup\ContactsPopup;
use frontend\widgets\infoVisa\InfoVisa;
use frontend\assets\template_first\MainAsset;
use frontend\assets\template_first\TourSearchAsset;
use frontend\widgets\TourNearest;
use frontend\widgets\Call;
use frontend\widgets\IntegrationCall;
use frontend\widgets\popup\QrPopup;

/* @var $this View */
/* @var $content string */

$modelFavicon = Favicon::find()->one();

if (!empty($this->params['headerName']) && $this->params['headerName'] == '_header-toru-search') {
    TourSearchAsset::register($this);
} else {
    MainAsset::register($this);
}
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?= $this->render('@frontend/views/layouts/partials/header_seo') ?>

    <title><?= Html::encode($this->title) ?></title>

    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
        <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
    <?php } else { ?>
        <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
    <?php } ?>

    <?php $this->registerCsrfMetaTags() ?>

    <?php $this->head() ?>
    <link rel="stylesheet" href="/css/custom-icons.css">

    <?= \frontend\helpers\SitePartnerHelper::loadStyle() ?>
</head>
<body class="rebrand">
<?= $this->render('@frontend/views/layouts/partials/body_seo') ?>

<div class="body-substrate"></div>

<?php $this->beginBody() ?>
<div id="loader-wrapper">
    <div id="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<?php //= $this->render('_pre_loader') ?>

<?php if (!empty($this->params['headerName'])) { ?>
    <?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>
<?php } else { ?>
    <?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>
<?php } ?>

<div id="alert-wrapper" class="position-absolute text-center">
    <div class="container text-left"><?= Alert::widget() ?></div>
</div>

<?php echo $this->params['customParam'] ?? ''; ?>
<?= $content ?>

<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/_footer') ?>

<?= $this->render('@frontend/views/layouts/translation-js') ?>
<?= $this->render('@frontend/views/layouts/changeFaviconAndTitle-js') ?>

<?php $this->endBody() ?>

<?= $this->render('@app/views/layouts/calendar/calendar'); ?>
</body>
</html>
<?php $this->endPage() ?>
