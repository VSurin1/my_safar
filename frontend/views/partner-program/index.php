<?php

use frontend\assets\tour\TourViewAsset;

TourViewAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FaqSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Станьте партнером Safar Travel прямо сейчас');
$this->registerMetaTag(['name' => 'description', 'content' => 'Станьте партнером Safar Travel прямо сейчас. Мы создали удобную и прибыльную партнерскую программу для наших партнеров.']);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'партнерам, Safar Travel, поддержка, удобства, программа, платформа, продажи, виджет, сайт, сотрудничество, заявка, профиль, администрация, бонусы, возможности, преимущества, вопрос, рынок, вход, регистрация']);
?>

<section class="section-space bg-primary-3p position-relative z-1 bg-primary-1000">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/about-el-1.png" alt="image" class="img-fluid about-img-el about-img-el--1">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/about-el-2.png" alt="image" class="img-fluid about-img-el about-img-el--2">
    <div class="container">
        <div class="row justify-content-xl-between">
        <div class="col-lg-6 col-xl-5">
            <div class="position-relative text-center section-space--sm-bottom pb-lg-0" style="margin-top: 75px;">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/partner-offer.png" alt="Партнерам" class="img-fluid">
            </div>
        </div>
        <div class="col-md-10 col-lg-6 mx-auto me-lg-0">
            <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
            <span class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
            </span>
            <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"> <?= Yii::t('app', 'Партнерам') ?> </span>
            </span>
            <h2 class="mt-4 mb-10"> <?= Yii::t('app', 'Станьте партнером Safar Travel прямо сейчас') ?> </h2>
            <div class="list-group about-tab mb-7">
            <a class="list-group-item active" data-bs-toggle="list" href="#list-residential"> <?= Yii::t('app', 'Забота') ?></a>
            <a class="list-group-item" data-bs-toggle="list" href="#list-aprtments"> <?= Yii::t('app', 'Поддержка') ?> </a>
            <a class="list-group-item" data-bs-toggle="list" href="#list-commercial"> <?= Yii::t('app', 'Удобства') ?> </a>
            </div>
            <div class="tab-content mb-8">
            <div class="tab-pane fade show active" id="list-residential">
                <p class="mb-0"> <?= Yii::t('app', 'Мы создали удобную и прибыльную партнерскую программу для наших партнеров.') ?> </p>
            </div>
            <div class="tab-pane fade" id="list-aprtments">
                <p class="mb-0"> <?= Yii::t('app', 'Поддержка на нашем сервисе всегда на связи с нашими партнерами для решения любых вопросов, которые могут возникнуть у наших партнеров.') ?> </p>
            </div>
            <div class="tab-pane fade" id="list-commercial">
                <p class="mb-0"> <?= Yii::t('app', 'Мы постоянно улучшаем функционал и приятно радуем наших партнеров новым функционалом. Чтобы им было еще удобнее пользоваться нашим сервисом.') ?>
                </p>
            </div>
            </div>
            <ul class="list list-row flex-wrap about-list mb-10">
            <li>
                <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined mat-icon clr-primary-300 icon-library-add-check"> </span>
                <p class="mb-0"> <?= Yii::t('app', 'Удобная публикация своих туров на платформе') ?></p>
                </div>
            </li>
            <li>
                <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined mat-icon clr-secondary-300 icon-library-add-check"> </span>
                <p class="mb-0"> <?= Yii::t('app', 'Возможность заработать продавая с помощью виджета') ?></p>
                </div>
            </li>
            <li>
                <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined mat-icon clr-tertiary-300 icon-library-add-check"> </span>
                <p class="mb-0"> <?= Yii::t('app', 'Возможность заработать продавая с помощью сайта') ?> </p>
                </div>
            </li>
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-4 gap-md-10">
            <a href="/partner"
                class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium">
                <span class="d-inline-block"> <?= Yii::t('app', 'Начать сотрудничество') ?> </span>
                <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
            </a>
            <div class="d-flex align-items-center gap-2 gap-md-4">
                <div
                class="d-grid place-content-center w-12 h-12 rounded-circle bg-primary-50 clr-primary-300 flex-shrink-0">
                <span class="material-symbols-outlined mat-icon icon-headset-mic"> </span>
                </div>
                <div class="flex-grow">
                <p class="mb-1"> <?= Yii::t('app', 'Поддержка') ?> </p>
                <p class="mb-0 fs-18 fw-medium"><a href="tel:+996558585555" class="other-pages__btn-phone">+996 558 58 55 55</a></p>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</section>
<!-- /About Section -->
<!-- Working Process -->
<section class="section-space">
    <div class="section-space--sm-bottom">
        <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xxl-6">
            <div class="text-center">
                <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
                <span
                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                </span>
                <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"> <?= Yii::t('app', 'Сотрудничество') ?> </span>
                </span>
                <h2 class="mt-4 mb-6"><?= Yii::t('app', 'Как начать работу?') ?></h2>
                <p class="mb-0"> <?= Yii::t('app', 'Мы собрали простые шаги для начала нашей с Вами работы') ?> </p>
            </div>
            </div>
        </div>
        </div>
    </div>
    <div class="container">
        <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="border border-neutral-40 rounded-4 p-8 bg-neutral-0 text-center h-100">
            <div class="d-inline-block position-relative">
                <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/request.jpeg" alt="image" class="img-fluid"
                style="width: 120px; height: 120px; border-radius: 50%;    object-fit: cover;">
                <span
                class="d-grid place-content-center w-10 h-10 rounded-circle bg-primary-300 clr-neutral-0 position-absolute top-0 left-0">
                <span class="h4 m-0"> 1 </span>
                </span>
            </div>
            <h3 class="mt-8 mb-6"> <?= Yii::t('app', 'Подача заявки') ?> </h3>
            <p class="mb-0"> <?= Yii::t('app', 'Заполните информацию о себе и оформите профиль') ?></p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="border border-neutral-40 rounded-4 p-8 bg-neutral-0 text-center h-100">
            <div class="d-inline-block position-relative">
                <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/check.jpeg" alt="image" class="img-fluid"
                style="width: 120px; height: 120px; border-radius: 50%;    object-fit: cover;">
                <span
                class="d-grid place-content-center w-10 h-10 rounded-circle bg-primary-300 clr-neutral-0 position-absolute top-0 left-0">
                <span class="h4 m-0"> 2 </span>
                </span>
            </div>
            <h3 class="mt-8 mb-6"> <?= Yii::t('app', 'Проверка') ?> </h3>
            <p class="mb-0"> <?= Yii::t('app', 'Администрация проверит Ваш профиль. Обычно это занимает 1 час') ?></p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="border border-neutral-40 rounded-4 p-8 bg-neutral-0 text-center h-100">
            <div class="d-inline-block position-relative">
                <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/partners.jpeg" alt="image" class="img-fluid"
                style="width: 120px; height: 120px; border-radius: 50%;    object-fit: cover;">
                <span
                class="d-grid place-content-center w-10 h-10 rounded-circle bg-primary-300 clr-neutral-0 position-absolute top-0 left-0">
                <span class="h4 m-0"> 3 </span>
                </span>
            </div>
            <h3 class="mt-8 mb-6"> <?= Yii::t('app', 'Сотрудничество') ?> </h3>
            <p class="mb-0"> <?= Yii::t('app', 'Вы можете публиковать и зарабатывать вместе с нами') ?></p>
            </div>
        </div>
        </div>
    </div>
</section>
<!-- /Working Process -->
<!-- Why Choos Us -->
<div class="section-space bg-primary-5p position-relative z-1 bg-primary-1000">
    <div class="container">
        <div class="row">
        <div class="col-lg-6">
            <div class="position-relative z-1 text-center text-xxl-start section-space--sm-bottom pb-lg-0">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/more-partner.webp" alt="image" class="img-fluid"
                style="height: 555px; width: 95%; object-fit: contain;">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/why-choose-el-1.png" alt="image" class="img-fluid why-choose-el why-choose-el--1">
            <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/why-choose-el-2.png" alt="image" class="img-fluid why-choose-el why-choose-el--2">
            </div>
        </div>
        <div class="col-lg-6">
            <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
            <span class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
            </span>
            <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= Yii::t('app', 'Подробнее') ?> </span>
            </span>
            <h2 class="mt-4 mb-6"> <?= Yii::t('app', 'О партнерской программе') ?></h2>
            <p class="mb-10 clr-neutral-500"> <?= Yii::t('app', 'Мы создали удобную и функциональную админ панель для наших партнеров. Контролируйте свои показатели с любой точки мира. Все всегда под рукой') ?>
            </p>
            <ul class="list gap-6 mb-10">
            <li>
                <div class="d-flex gap-6 align-items-start">
                <div class="flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fs-60 clr-primary-300 icon-add-chart">  </span>
                </div>
                <div class="flex-grow-1">
                    <h4 class="mb-3"> <?= Yii::t('app', 'Контроль показателей') ?> </h4>
                    <p class="mb-0 clr-neutral-500"><?= Yii::t('app', 'Смотрите свои показатели с любого места. Все всегда под рукой') ?> </p>
                </div>
                </div>
            </li>
            <li>
                <div class="d-flex gap-6 align-items-start">
                <div class="flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fs-60 clr-secondary-300 icon-attach-money">  </span>
                </div>
                <div class="flex-grow-1">
                    <h4 class="mb-3"> <?= Yii::t('app', 'Хорошие бонусы за продажи') ?> </h4>
                    <p class="mb-0 clr-neutral-500"> <?= Yii::t('app', 'Мы даем хорошие бонусы нашим партнерам, которые продают услуги') ?></p>
                </div>
                </div>
            </li>
            <li>
                <div class="d-flex gap-6 align-items-start">
                <div class="flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fs-60 clr-tertiary-300 icon-add-ic-call">  </span>
                </div>
                <div class="flex-grow-1">
                    <h4 class="mb-3"> <?= Yii::t('app', 'Поддержка') ?> </h4>
                    <p class="mb-0 clr-neutral-500"> <?= Yii::t('app', 'Наша дружелюбная поддержка всегда на связи и поможет нашим партнерам') ?>
                    </p>
                </div>
                </div>
            </li>
            </ul>
            <a href="/partner"
            class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium">
            <span class="d-inline-block"> <?= Yii::t('app', 'Начать сотрудничество') ?></span>
            <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
            </a>
        </div>
        </div>
    </div>
</div>
<!-- /Why Choos Us -->
<!-- Explore Property -->
<section class="section-space pb-0 explore-property-section">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-1.png" alt="image"
        class="img-fluid explore-property-section__el explore-property-section__el-1">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-2.png" alt="image"
        class="img-fluid explore-property-section__el explore-property-section__el-2">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/explore-el-3.png" alt="image"
        class="img-fluid explore-property-section__el explore-property-section__el-3">
    <div class="section-space--sm-bottom">
        <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7 col-xl-6">
            <div class="text-center">
                <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                <span
                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                </span>
                <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold">Safar Travel</span>
                </span>
                <h2 class="mt-4 mb-6"> <?= Yii::t('app', 'Добро пожаловать в Саудовскую Аравию!') ?> </h2>
                <p class="mb-0"><?= Yii::t('app', 'Туры онлайн') ?>
                </p>
            </div>
            </div>
        </div>
        </div>
    </div>
    <div class="explore-property-section__content">
        <div class="container">
        <div class="row">
            <div class="col-12">
            <div class="property-showcase bg-neutral-0 p-1 rounded-4 overflow-hidden position-relative z-1">
                <img src="<?= Yii::getAlias('@web') ?>/img/background-video-preloader.jpg" alt="image" class="img-fluid w-100 rounded-4 z-n1 border">
                <a href="https://player.vimeo.com/video/936645505?badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479"
                class="video-popup link d-grid place-content-center w-14 h-14 rounded-circle bg-tertiary-300 clr-neutral-900 z-2 position-absolute position-center video-popup__play">
                <span class="material-symbols-rounded mat-icon solid fs-36 icon-play-arrow"> </span>
                </a>
            </div>
            </div>
        </div>
        </div>
    </div>
</section>
<!-- /Explore Property -->
<!-- Counter -->
<div class="section-space bg-neutral-1000 position-relative z-1">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/counter-el.png" alt="image"
        class="img-fluid d-none d-xxl-block z-n1 position-absolute left-0 bottom-0">
    <div class="container">
        <div class="row gy-5 gy-md-0">
        <div class="col-sm-6 col-md-3">
            <div class="text-center">
            <div class="w-20 h-20 d-grid place-content-center bg-primary-300 clr-neutral-0 rounded-circle mx-auto color-black" style="background: #4fa1ed;">
                <span class="material-symbols-outlined mat-icon fs-40 icon-library-add-check"> </span>
            </div>
            <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                <span class="counter-up">3</span> k </span>
            <p class="mb-0 clr-neutral-0 color-black"> <?= Yii::t('app', 'Партнеров') ?> </p>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="text-center">
            <div class="w-20 h-20 d-grid place-content-center bg-secondary-300 clr-neutral-0 rounded-circle mx-auto color-black">
                <span class="material-symbols-outlined mat-icon fs-40 icon-thumb-up"> </span>
            </div>
            <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                <span class="counter-up">1</span>k </span>
            <p class="mb-0 clr-neutral-0 color-black"> <?= Yii::t('app', 'Отзывов') ?> </p>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="text-center">
            <div class="w-20 h-20 d-grid place-content-center bg-tertiary-300 clr-neutral-0 rounded-circle mx-auto color-black">
                <span class="material-symbols-outlined mat-icon fs-40 icon-switch-account"> </span>
            </div>
            <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                <span class="counter-up">10000</span>+ </span>
            <p class="mb-0 clr-neutral-0 color-black"> <?= Yii::t('app', 'Выплат') ?> </p>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="text-center">
            <div class="w-20 h-20 d-grid place-content-center bg-primary-300 clr-neutral-0 rounded-circle mx-auto color-black" style="background: #4fa1ed;">
                <span class="material-symbols-outlined mat-icon fs-40 icon-social-leaderboard"> </span>
            </div>
            <span class="d-block d4 mt-6 mb-2 clr-neutral-0 color-black">
                <span class="counter-up">10</span>+ </span>
            <p class="mb-0 clr-neutral-0 color-black"> <?= Yii::t('app', 'Сертификатов') ?> </p>
            </div>
        </div>
        </div>
    </div>
</div>
<!-- /Counter -->
<!-- Author & CTA Container -->
<section class="auth-container overflow-hidden">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/element-1.png" alt="image" class="img-fluid auth-container__el-1 auth-container__el">
    <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/element-2.png" alt="image" class="img-fluid auth-container__el-2 auth-container__el">
    <div class="container" style="margin-top: 95px;">
        <div class="row">
        <div class="col-12">
            <div class="cta-section section-space--sm">
            <div class="row">
                <div class="col-md-8 col-lg-7 col-xxl-6">
                <span class="d-inline-flex align-items-center gap-4 rounded-pill py-1 ps-1 pe-5 bg-primary-50">
                    <span
                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                    </span>
                    <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"><?= Yii::t('app', 'Сотрудничество') ?> </span>
                </span>
                <h2 class="mt-4 mb-10"> <?= Yii::t('app', 'Можем начать прямо сейчас') ?> </h2>
                <a href="/partner"
                    class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-semibold">
                    <span class="d-inline-block"> <?= Yii::t('app', 'Стать нашим партнером') ?> </span>
                    <span class="material-symbols-outlined mat-icon fw-200"> trending_flat </span>
                </a>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</section>
<!-- /Author & CTA Container -->
<!-- Benefit Section -->
<section class="section-space pb-0">
    <div class="section-space benefit-section">
        <div class="section-space--sm-bottom">
        <div class="container">
            <div class="row justify-content-lg-end">
            <div class="col-lg-6 col-xl-5">
                <ul class="list list-row align-items-center mb-2">
                <li>
                    <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                </li>
                <li>
                    <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                </li>
                <li>
                    <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                </li>
                <li>
                    <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                </li>
                <li>
                    <span class="material-symbols-outlined mat-icon solid clr-tertiary-300 icon-star-rate"> </span>
                </li>
                </ul>
                <p class="mb-0 fs-18">
                    <?= Yii::t('app', '<a href="#" class="link clr-primary-300 :clr-primary-400 fw-medium">Все 100%</a> партнеров довольны сотрудничеством с нами') ?>
                </p>
            </div>
            </div>
        </div>
        </div>
        <div class="container">
        <div class="row justify-content-lg-end">
            <div class="col-lg-8 col-xl-7">
            <div class="benefit-section__content">
                <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
                <span
                    class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                    <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
                </span>
                <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"> <?= Yii::t('app', 'Преимущества') ?> </span>
                </span>
                <h2 class="mt-4 mb-6"> <?= Yii::t('app', 'Для наших Партнеров') ?> </h2>
                <p class="mb-10"> <?= Yii::t('app', 'Мы собрали основные возможности нашего совместного сотрудничества') ?></p>
                <div class="row g-4">
                <div class="col-md-6">
                    <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                    <div class="flex-shrink-0">
                        <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/benefit-icon-1.png" alt="image" class="img-fluid">
                    </div>
                    <div class="flex-grow-1 text-break">
                        <h5> <?= Yii::t('app', 'Гибкая система бонусов') ?> </h5>
                        <p class="mb-0"> <?= Yii::t('app', 'Разные уровни начислений и хороший размер бонусов') ?></p>
                    </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                    <div class="flex-shrink-0">
                        <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/benefit-icon-2.png" alt="image" class="img-fluid">
                    </div>
                    <div class="flex-grow-1 text-break">
                        <h5> <?= Yii::t('app', 'Расширенная география клиентов') ?> </h5>
                        <p class="mb-0"> <?= Yii::t('app', 'Мы работаем на разных рынках в разных странах') ?></p>
                    </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                    <div class="flex-shrink-0">
                        <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/benefit-icon-3.png" alt="image" class="img-fluid">
                    </div>
                    <div class="flex-grow-1 text-break">
                        <h5> <?= Yii::t('app', 'Контроль продаж и публикаций') ?></h5>
                        <p class="mb-0"> <?= Yii::t('app', 'Возможность видеть подробный анализ по своим публикациям и продажам') ?></p>
                    </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-5 rounded-4 bg-primary-5p p-6 bg-primary-1000">
                    <div class="flex-shrink-0">
                        <img src="<?= Yii::getAlias('@web') ?>/img/site-widget/benefit-icon-4.png" alt="image" class="img-fluid">
                    </div>
                    <div class="flex-grow-1 text-break">
                        <h5> <?= Yii::t('app', 'Постоянная забота') ?> </h5>
                        <p class="mb-0"> <?= Yii::t('app', '24/7 Мы всегда на связи и рады помочь нашим партнерам по любым вопросам') ?> </p>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</section>
<!-- /Benefit Section -->
<!-- FAQ Section  -->
<div class="section-space faq-section">
<img src="<?= Yii::getAlias('@web') ?>/img/site-widget/faq-el-1.png" alt="image" class="img-fluid faq-section__el faq-section__el-1">
<img src="<?= Yii::getAlias('@web') ?>/img/site-widget/faq-el-2.png" alt="image" class="img-fluid faq-section__el faq-section__el-2">
<div class="section-space--sm-bottom">
    <div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xxl-6">
        <div class="text-center">
            <span class="d-inline-flex align-items-center bg-primary-50 gap-4 rounded-pill py-1 ps-1 pe-5">
            <span
                class="w-9 h-9 rounded-circle d-grid place-content-center bg-primary-300 clr-neutral-0 flex-shrink-0">
                <span class="material-symbols-outlined mat-icon fw-200"> arrow_right_alt </span>
            </span>
            <span class="h5 lh-1 m-0 clr-primary-400 fw-semibold"> <?= Yii::t('app', 'FAQs') ?> </span>
            </span>
            <h2 class="mt-4 mb-6"> <?= Yii::t('app', 'Часто задаваемые вопросы от наших Партнеров') ?> </h2>
            <p class="mb-0"><?= Yii::t('app', 'Найдите ответ на Ваш вопрос прямо сейчас') ?></p>
        </div>
        </div>
    </div>
    </div>
</div>
<div class="container">
    <div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="accordion accordion--separated accordion--secondary" id="accordionExample">
            <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                <?php if ($model->category == 4) { ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo<?= $key ?>" aria-expanded="false" aria-controls="collapseTwo<?= $key ?>"> <?= $model->title ?> </button>
                        </h2>
                        <div id="collapseTwo<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> <?= $model->desc ?> </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
    </div>
</div>
</div>

<style>
    .d-none {
        top: initial;
        left: 0;
    }
    @media (min-width: 992px) {
        .cta-section::before {
            content: "";
            position: absolute;
            inset-block-start: 1.5rem;
            inset-block-end: 0;
            inset-inline-start: 60%;
            inset-inline-end: 0;
            background-image: url(../../img/site-widget/call-to-action-partner.png);
            background-position: bottom;
            background-size: contain;
            background-repeat: no-repeat;
            z-index: -1;
        }
    }
    .section-space .accordion-header {
        margin: 0;
    } 
    .bg-neutral-1000 {
        background-color: #f3f5f6;
    }
    .property-showcase.bg-neutral-0 {
      background-color: #f3f5f6;
    }
    .property-showcase .border{
      border: none !important;
    }
    .explore-property-section__content::after {
        background-color: #f3f5f6;
    }
    .video-popup__play:hover {
      color: #fff;
    }
</style>