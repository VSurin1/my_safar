<?php 

use frontend\assets\InstallmentOrderAsset;
use common\models\HeaderContent;

$modelHeader = HeaderContent::find()->one();

InstallmentOrderAsset::register($this);
$this->title = Yii::t('app', 'Спасибо за ваш заказ!');
?>

<main class="main  thankyou-page">
    <div class="main-wrapper">
        <div class="main-inner">
            <div class="logo">
                <div class="logo-icon">
                    <img src="<?= $modelHeader->getHeaderLogo(); ?>" alt="Logo">
                </div>
            </div>
            <article>
                <h1><?= Yii::t('app', '<span>Спасибо!</span>за ваш заказ') ?></h1>
            </article>
        </div>
    </div>
</main>