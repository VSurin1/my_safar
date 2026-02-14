<?php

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


/* @var $this View */
/* @var $content string */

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
    <title><?= Html::encode($this->title) ?></title>

    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="yandex-verification" content="ef7e667f63187c28" />
    <meta name="google-site-verification" content="Uc6ZQTZV_8PpGxXSl9fm4OaFdWpG1sVlgNGuzBZ-FJw" />

    <?php $this->registerCsrfMetaTags() ?>

    <?php $this->head() ?>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-K0MHNJBLKF"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-K0MHNJBLKF');
    </script>

    <meta name="facebook-domain-verification" content="jimhrmu1bb9j4gfkf1c8aw09r940iz" />
</head>
<body class="new-body" style="margin: 0px;">

<?php $this->beginBody() ?>
<div id="loader-wrapper">
    <div id="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<?= $this->render('_pre_loader') ?>

<?php if (!empty($this->params['headerName'])) { ?>
    <?= $this->render($this->params['headerName']) ?>
<?php } else { ?>
    <?= $this->render('../header/main-header') ?>
<?php } ?>

<div id="alert-wrapper" class="position-absolute text-center">
    <div class="container text-left"><?= Alert::widget() ?></div>
</div>

<?php echo $this->params['customParam']; ?>
<?= $content ?>

<?= $this->render('../_footer') ?>

<?= AboutUsPopup::widget() ?>
<?= ContactsPopup::widget() ?>
<?= InfoVisa::widget() ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
