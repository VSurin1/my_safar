<?php
/* @var $this View */

/* @var $content string */

use common\models\favicon\Favicon;
use frontend\assets\TemplateAsset;
use frontend\widgets\Alert;
use yii\bootstrap4\Html;
use yii\web\View;
use frontend\widgets\Messenger;
use frontend\widgets\Review;

$modelFavicon = Favicon::find()->one();

TemplateAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?= $this->render('@frontend/views/layouts/partials/header_seo') ?>

    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
<!--     <link rel="stylesheet" href="/css/new-style.css" media="all"> -->
    <link rel="stylesheet" href="/nfile/css/style.css" media="all">
    <link rel="stylesheet" href="/nfile/css/home.css">
    <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
        <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
    <?php } else { ?>
        <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
    <?php } ?>
    <link rel="stylesheet" href="/css/custom-icons.css">

    <?= \frontend\helpers\SitePartnerHelper::loadStyle() ?>
</head>
<body class="rebrand">
<?= $this->render('@frontend/views/layouts/partials/body_seo') ?>

<?php $this->beginBody() ?>
<div id="loader-wrapper">
    <div id="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>

<div id="alert-wrapper" class="position-absolute text-center">
    <div class="container text-left"><?= Alert::widget() ?></div>
</div>
<?= $content ?>
<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/_footer') ?>
<?= $this->render('_scripts') ?>
<?= $this->render('mobile-modal/_menu-left'); ?>
<?= $this->render('mobile-modal/_menu'); ?>
<?php
if (isset($this->params['modals'])) {
    foreach ($this->params['modals'] as $modal) {
        echo $modal;
    }
}
?>

<?= $this->render('@frontend/views/layouts/translation-js') ?>
<?= $this->render('@frontend/views/layouts/changeFaviconAndTitle-js') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
