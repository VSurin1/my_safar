<?php

use common\models\favicon\Favicon;
use yii\helpers\Html;
use frontend\assets\UserProfileAsset;

/* @var $this \yii\web\View */
/* @var $content string */

$modelFavicon = Favicon::find()->one();

UserProfileAsset::register($this);

?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <?= $this->render('@frontend/views/layouts/partials/header_seo') ?>

        <meta charset="<?= Yii::$app->charset ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>

        <?php $this->head() ?>

        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

        <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
            <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
        <?php } else { ?>
            <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
        <?php } ?>

        <?= \frontend\helpers\SitePartnerHelper::loadStyle() ?>

    </head>
    <body class="sidebar-mini layout-fixed layout-navbar-fixed rebrand">
    <?= $this->render('@frontend/views/layouts/partials/body_seo') ?>

        <?php $this->beginBody() ?>
        <div class="wrapper">
           <?php  if (Yii::$app->session->hasFlash('success')): ?>
               <div id="toastsContainerTopRight" class="toasts-top-right fixed" style="right: 20px; top: 50px;"><div class="toast bg-success fade show" role="alert" aria-live="assertive" aria-atomic="true"><div class="toast-body">
                   <?= is_array(Yii::$app->session->getFlash('success')) ? 'Изменения сохранено' : Yii::$app->session->getFlash('success') ?>
               </div></div></div>
               <script>
                   setTimeout(() => {
                       $('#toastsContainerTopRight').hide();
                   }, 2000);
               </script>
            <?php endif; ?>

            <?= $this->render('../header/main-header.php') ?>

            <?= $this->render('left.php') ?>

            <div class="content-wrapper">
                <?= $content ?>
            </div>

        </div>

        <?= $this->render('@frontend/views/layouts/translation-js') ?>
        <?= $this->render('@frontend/views/layouts/changeFaviconAndTitle-js') ?>

        <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>