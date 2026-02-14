<?php
/* @var $this View */

/* @var $content string */

use common\models\favicon\Favicon;
use frontend\assets\TemplateAsset;
use frontend\widgets\Alert;
use frontend\widgets\login\Login;
use frontend\widgets\registry\Registry;
use yii\bootstrap4\Html;
use yii\web\View;
use frontend\widgets\Messenger;
use frontend\widgets\Review;

$modelFavicon = Favicon::find()->one();

//TemplateAsset::register($this);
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

    <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
        <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
    <?php } else { ?>
        <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
    <?php } ?>

    <?php $this->head() ?>

    <!-- GOOGLE WEB FONT-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
            href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;500&family=Montserrat:wght@300;400;500;600;700&display=swap"
            rel="stylesheet">

    <link rel="stylesheet" href="/css/custom-icons.css">

    <?= \frontend\helpers\SitePartnerHelper::loadStyle() ?>
</head>
<body class="datepicker_mobile_full rebrand">
<?= $this->render('@frontend/views/layouts/partials/body_seo') ?>

<?php $this->beginBody() ?>
<div class="wrapper">
<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/header/main-header') ?>

<?= $content ?>
</div>
<?= \frontend\helpers\SitePartnerHelper::viewRender($this, 'layouts/_footer') ?>

<?php
if (isset($this->params['modals'])) {
    foreach ($this->params['modals'] as $modal) {
        echo $modal;
    }
}
?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
