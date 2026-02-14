<?php

use frontend\assets\tour\TourViewAsset;

TourViewAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FaqSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Вопрос - Ответ');
$this->registerMetaTag(['name' => 'description', 'content' => 'Эта страница - это сборник ответов на вопросы, которые наиболее часто задают пользователи. Данный раздел является своеобразным справочником полезной информации']);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'вход, регистрация, о нас, партнерам, агентам, виджет, сайт, вопрос, ответ, кабинет, пароль, аккаунт, клиент, услуга, сервис, профиль, возможность, заказать, продажи, поддержка']);
?>

<div class="section-space">
    <div class="container">
      <div class="row g-4 justify-content-xxl-between">
        <div class="col-lg-4 col-xxl-3">
          <div class="bg-primary-5p rounded-4 p-6 mb-6">
            <div class="list-group faq-nav">
              <a class="list-group-item faq-nav__link active" data-bs-toggle="list" href="#registration"> 01. <?= Yii::t('app', 'Вход/Регистрация') ?></a>
              <a class="list-group-item faq-nav__link" data-bs-toggle="list" href="#about-us"> 02. <?= Yii::t('app', 'О нас') ?> </a>
              <a class="list-group-item faq-nav__link" data-bs-toggle="list" href="#partners"> 03. <?= Yii::t('app', 'Партнерам') ?>
              </a>
              <a class="list-group-item faq-nav__link" data-bs-toggle="list" href="#agents"> 04. <?= Yii::t('app', 'Агентам') ?>
              </a>
<!--              <a class="list-group-item faq-nav__link" data-bs-toggle="list" href="#widgets"> 05 Виджеты </a>-->
<!--              <a class="list-group-item faq-nav__link" data-bs-toggle="list" href="#site-with-widgets"> 06. Готовые сайты с-->
<!--                виджетами</a>-->
              <a class="list-group-item faq-nav__link" data-bs-toggle="list" href="#installment"> 05. <?= Yii::t('app', 'Рассрочка') ?></a>
            </div>
          </div>
          <div class="px-6 py-10 rounded-4 faq-banner overflow-hidden">
            <h4 class="mb-10 clr-neutral-0"> <?= Yii::t('app', 'Не нашли ответ на свой вопрос ?') ?></h4>
            <a href="#" class="link py-3 px-6 bg-neutral-0 rounded-pill fw-semibold clr-primary-300 actions-header__contacts menu-btn-contacts-popup"> <?= Yii::t('app', 'Поддержка') ?> </a>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="tab-content">
            <div class="tab-pane fade show active" id="registration">
              <div class="accordion accordion--separated accordion--secondary" id="accordionExample">
                <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                    <?php if ($model->category == 2) { ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse<?= $key ?>" aria-expanded="true" aria-controls="collapse<?= $key ?>"> <?= $model->title ?> </button>
                            </h2>
                            <div id="collapse<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body"><?= $model->desc ?> </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
              </div>
            </div>
            <div class="tab-pane fade" id="about-us">
              <div class="accordion accordion--separated accordion--secondary" id="accordionExample2">
                <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                    <?php if ($model->category == 3) { ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo<?= $key ?>" aria-expanded="false" aria-controls="collapseTwo<?= $key ?>"> <?= $model->title ?> </button>
                            </h2>
                            <div id="collapseTwo<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
                                <div class="accordion-body"><?= $model->desc ?> </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
              </div>
            </div>
            <div class="tab-pane fade" id="partners">
              <div class="accordion accordion--separated accordion--secondary" id="accordionExample3">
                <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                    <?php if ($model->category == 4) { ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree<?= $key ?>" aria-expanded="false" aria-controls="collapseThree<?= $key ?>"> <?= $model->title ?> </button>
                            </h2>
                            <div id="collapseThree<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample3">
                                <div class="accordion-body"><?= $model->desc ?> </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
              </div>
            </div>
            <div class="tab-pane fade" id="agents">
              <div class="accordion accordion--separated accordion--secondary" id="accordionExample4">
                <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                    <?php if ($model->category == 5) { ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour<?= $key ?>" aria-expanded="false" aria-controls="collapseFour<?= $key ?>"> <?= $model->title ?> </button>
                            </h2>
                            <div id="collapseFour<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample4">
                                <div class="accordion-body"> <?= $model->desc ?> </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
              </div>
            </div>
<!--            <div class="tab-pane fade" id="widgets">-->
<!--              <div class="accordion accordion--separated accordion--secondary" id="accordionExample6">-->
<!--                --><?php //foreach ($dataProvider->getModels() as $key => $model) { ?>
<!--                    --><?php //if ($model->category == 6) { ?>
<!--                        <div class="accordion-item">-->
<!--                            <h2 class="accordion-header">-->
<!--                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"-->
<!--                                data-bs-target="#collapseSix--><?php //= $key ?><!--" aria-expanded="false" aria-controls="collapseSix--><?php //= $key ?><!--"> --><?php //= $model->title ?><!-- </button>-->
<!--                            </h2>-->
<!--                            <div id="collapseSix--><?php //= $key ?><!--" class="accordion-collapse collapse" data-bs-parent="#accordionExample6">-->
<!--                                <div class="accordion-body">--><?php //= $model->desc ?><!-- </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    --><?php //} ?>
<!--                --><?php //} ?>
<!--              </div>-->
<!--            </div>-->
<!--            <div class="tab-pane fade" id="site-with-widgets">-->
<!--              <div class="accordion accordion--separated accordion--secondary" id="accordionExample7">-->
<!--                --><?php //foreach ($dataProvider->getModels() as $key => $model) { ?>
<!--                    --><?php //if ($model->category == 7) { ?>
<!--                        <div class="accordion-item">-->
<!--                            <h2 class="accordion-header">-->
<!--                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"-->
<!--                                data-bs-target="#collapseSeven--><?php //= $key ?><!--" aria-expanded="false" aria-controls="collapseSeven--><?php //= $key ?><!--"> --><?php //= $model->title ?><!-- </button>-->
<!--                            </h2>-->
<!--                            <div id="collapseSeven--><?php //= $key ?><!--" class="accordion-collapse collapse" data-bs-parent="#accordionExample7">-->
<!--                                <div class="accordion-body">--><?php //= $model->desc ?><!-- </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    --><?php //} ?>
<!--                --><?php //} ?>
<!--              </div>-->
<!--            </div>-->
            <div class="tab-pane fade" id="installment">
              <div class="accordion accordion--separated accordion--secondary" id="accordionExample8">
                <?php foreach ($dataProvider->getModels() as $key => $model) { ?>
                    <?php if ($model->category == 8) { ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseEight<?= $key ?>" aria-expanded="false" aria-controls="collapseEight<?= $key ?>"> <?= $model->title ?> </button>
                            </h2>
                            <div id="collapseEight<?= $key ?>" class="accordion-collapse collapse" data-bs-parent="#accordionExample8">
                                <div class="accordion-body"><?= $model->desc ?> </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<style>
    .section-space .accordion-header {
        margin-bottom: 0;
    }
    .section-space .faq-banner h4 {
        color: #fff;
    }
</style>