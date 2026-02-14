<?php

/* @var $this \yii\web\View */

/* @var $content string */

use common\models\favicon\Favicon;
use backend\assets\AppAsset;
use kartik\dialog\Dialog;
use yii\helpers\Html;

$modelFavicon = Favicon::find()->one();

AppAsset::register($this);
$directoryAsset = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');// TODO: This is need to demo avatar
Dialog::widget([]);

$this->registerJsVar('frontSite',  Yii::$app->params['frontSite']);
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
        <link rel="stylesheet" href="/css/custom-icons.css">
        <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
            <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
        <?php } else { ?>
            <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
        <?php } ?>

        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script src="<?= Yii::getAlias('@web/js/components/form/edit-inline-field.js') ?>"></script>

        <?= \frontend\helpers\SitePartnerHelper::loadStyle() ?>
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
    <?php $this->beginBody() ?>
    <div class="wrapper">

        <?= $this->render(
            'header.php',
            ['directoryAsset' => $directoryAsset]
        ) ?>

        <?= $this->render(
            'left.php',
            ['directoryAsset' => $directoryAsset]
        )
        ?>

        <?= $this->render(
            'content.php',
            ['content' => $content]
        ) ?>

    </div>

    <?= backend\widgets\BotTranslate::widget(); ?>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>