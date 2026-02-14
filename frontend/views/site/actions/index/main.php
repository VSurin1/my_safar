<?php

use yii\web\View;
use yii\helpers\Html;
use frontend\assets\TourAsset;

/* @var $this View */

$this->title = 'Туры онлайн - Паломнические туры';
TourAsset::register($this);
?>

<div class="mob-menu">
    <div class="mob-menu__bg">
    </div>
    <div class="container mob-menu__container">
        <div class="mob-menu__top"></div>
        <div class="mob-menu__content"></div>
    </div>
</div>
<main class="main-page">
    <section class="hero 100vh">
        <div class="hero__bg-items">
            <div class="hero__bg-item active" data-index="3">
                <img src="img/main/bg_1.jpg" class="main-bg" alt="bg">
            </div>
            <div class="hero__bg-item" data-index="2">
                <img src="img/main/bg_2.jpg" class="pilgrimage-bg" alt="bg">
            </div>
            <div class="hero__bg-item" data-index="1">
                <img src="img/main/bg_3.jpg" alt="bg">
            </div>
        </div>
        <div class="container">
            <div class="hero__wrapper">
                <div class="hero__btns">
                    <?= Html::a('Поломнические туры', ['site/pilgrimage-tours'], ['class' => 'hero__btn btn', 'data-bg' => 1]) ?>
                </div>
            </div>
        </div>
    </section>
    <a class="squirrel__btn btn-reset popup-youtube" href="https://www.youtube.com/watch?v=dsjjN6jVPuI">
        <img src="img/squirrel.svg" alt="squirrel about">
        <span class="squirrel__btn-sky">Узнать о нас</span>
    </a>
</main>
