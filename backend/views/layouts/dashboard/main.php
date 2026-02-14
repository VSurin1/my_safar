<?php

/* @var $this \yii\web\View */

/* @var $content string */

use common\models\favicon\Favicon;
use backend\assets\dashboard\DashboardAsset;
use yii\helpers\Html;

$modelFavicon = Favicon::find()->one();

DashboardAsset::register($this);
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?= Html::csrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>

        <!-- End layout styles -->
        <?php if ($modelFavicon && $modelFavicon->getFaviconLink()) { ?>
            <link rel="icon" type="image/x-icon" href="<?= $modelFavicon->getFaviconLink(); ?>" sizes="32x32" />
        <?php } else { ?>
            <link rel="icon" href="data:;base64,iVBORw0KGgo=" />
        <?php } ?>

        <?= \frontend\helpers\SitePartnerHelper::loadStyle() ?>
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
    <?php $this->beginBody() ?>

    <?= $this->render(
        'content.php',
        ['content' => $content]
    ) ?>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>