<?php

use common\widgets\AlertSimple;
use partners\frontend\assets\MainAsset;
use yii\helpers\Html;
use partners\frontend\models\rbac\RBAC;

/** @var \yii\web\View $this */
/** @var string $content */

MainAsset::register($this);
?>

<?php $this->beginPage() ?>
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
    <?php
        if (
            Yii::$app->user->can(RBAC::ROLE_MANAGER)
            || Yii::$app->user->can(RBAC::ROLE_AGENT)
        ) {
            echo $this->render('_sidebar_members');
        } else {
            echo $this->render('_sidebar');
        }
    ?>

    <?= $this->render('_header') ?>

    <div class="page-wrapper">
        <div class="page-content">
            <?= AlertSimple::widget() ?>
            <?= $content ?>
        </div>
    </div>
    <div class="overlay toggle-icon"></div>
    <a href="javaScript:;" class="back-to-top">
        <i class='bx bxs-up-arrow-alt'></i>
    </a>
    <footer class="page-footer">
        <p class="mb-0">Copyright © 2023. Все права защищены.</p>
    </footer>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();