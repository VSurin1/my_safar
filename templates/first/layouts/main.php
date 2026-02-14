<?php

use common\models\favicon\Favicon;
use templates\first\assets\MainAsset;
use frontend\widgets\login\Login;
use frontend\widgets\registry\Registry;
use frontend\widgets\recoverPassword\RecoverPassword;
use frontend\widgets\aboutUsPopup\AboutUsPopup;
use frontend\widgets\popup\ContactsPopup;
use frontend\widgets\infoVisa\InfoVisa;
use frontend\widgets\Review;
use frontend\widgets\TourNearest;
use yii\bootstrap4\Html;
use yii\web\View;
use frontend\widgets\Alert;

/* @var $this View */
/* @var $content string */

$modelFavicon = Favicon::find()->one();

$mainAssets = MainAsset::register($this);
Yii::setAlias('@template', $mainAssets->baseUrl);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?= $this->render('@frontend/views/layouts/partials/header_seo') ?>

    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <?php $this->registerCsrfMetaTags() ?>

    <link rel="preload" href="<?= Yii::getAlias('@web') ?>/img/new-background.webp" as="image">

    <?php $this->head() ?>

    <title><?= Html::encode($this->title) ?></title>
    <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
        <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
    <?php } else { ?>
        <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
    <?php } ?>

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

        <?= $this->render('_pre_loader') ?>

        <div id="alert-wrapper" class="position-absolute text-center">
            <div class="container text-left"><?= Alert::widget() ?></div>
        </div>

        <div class="wrapper">
            <?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>

            <?= $content ?>

            <?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/_footer') ?>
        </div>

        <?php $currentLang = $_SESSION['lang'] ?>

        <script>var currentLang = '<?= $currentLang ?>';</script>

        <?= $this->render('@frontend/views/layouts/changeFaviconAndTitle-js') ?>
    <?php $this->endBody() ?>

    <?= $this->render('@app/views/layouts/calendar/calendar'); ?>
</body>
</html>
<?php $this->endPage() ?>
