<?php

use common\helpers\CurrencyHelper;
use frontend\assets\tour\TourViewAsset;

TourViewAsset::register($this);
$this->title = $modelTourCore->title;

?>

<div class="bg-primary-5p">
    <?= $this->render('_gallery', ['excursion_id' => $excursion->id]) ?>
    <div class="container">
      <div class="row">
        <div class="col-xl-8">
          <div class="section-space--sm">
            <div class="bg-neutral-0 rounded-4 py-8 px-5">
              <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-8">
                  <h2 class="m-0"> <?= $excursion->title ?> </h2>
                </div>
                <ul class="list list-row flex-wrap align-items-center list-divider-dot gap-4 gap-md-0">
                  <li>
                    <div class="d-flex align-items-center gap-2">
                      <span class="material-symbols-outlined mat-icon clr-secondary-400 icon-distance"> </span>
                      <p class="mb-0"><b> Как проходит:</b> <?= $excursion->action ?>
                      </p>
                    </div>
                  </li>
                  <li>
                    <p class="mb-0"> <b>Гид:</b> <span class="clr-primary-300">
                        <?= $excursion->guide_name ?></span>
                    </p>
                  </li>
                </ul>
                <div class="hr-dashed my-8"></div>
                <div class="row g-4">
                  <div class="col-md-4 col-lg-4">
                    <ul class="list gap-4">
                      <li>
                        <div class="d-flex align-items-center gap-2">
                          <div class="w-6 h-6 d-grid place-content-center rounded-circle flex-shrink-0 bg-primary-50">
                            <span class="material-symbols-outlined mat-icon fs-20 clr-primary-300 icon-check"> </span>
                          </div>
                          <span class="d-inline-block"> <b>Длительность:</b> <?= $excursion->time ?> </span>
                        </div>
                      </li>
                    </ul>
                  </div>
                  <div class="col-md-4 col-lg-4">
                    <ul class="list gap-4">
                      <li>
                        <div class="d-flex align-items-center gap-2">
                          <div class="w-6 h-6 d-grid place-content-center rounded-circle flex-shrink-0 bg-primary-50">
                            <span class="material-symbols-outlined mat-icon fs-20 clr-primary-300 icon-check"> </span>
                          </div>
                          <span class="d-inline-block"> <b>Дети:</b>
                          <?= $excursion->child ?> </span>
                        </div>
                      </li>
                    </ul>
                  </div>
                  <div class="col-md-4 col-lg-4">
                    <ul class="list gap-4">
                      <li>
                        <div class="d-flex align-items-center gap-2">
                          <div class="w-6 h-6 d-grid place-content-center rounded-circle flex-shrink-0 bg-primary-50">
                            <span class="material-symbols-outlined mat-icon fs-20 clr-primary-300 icon-check"> </span>
                          </div>
                          <span class="d-inline-block"> <?= $excursion->setting_sub_title ?> </span>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                <h4 class="mb-5"> Описание </h4>
                <p class="mb-5 clr-neutral-500">
                  <?= $excursion->short_description ?> </p>
              </div>
              <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                <p class="mb-5 clr-neutral-500">
                  <?= $excursion->description ?>
                </p>
              </div>
              <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                <h4 class="mb-5"> Организационные детали
                </h4>
                <p class="mb-5 clr-neutral-500">
                    <?= $excursion->organizational_details ?>
                </p>
              </div>
              <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                <h4 class="mb-5"> Место встречи
                </h4>
                <p class="mb-5 clr-neutral-500">
                  <?= $excursion->meeting_place ?> </p>
              </div>
              <div class="calendar p-6 mb-10" id="calendar">
                <section data-v-683b5632="">
                      <h3 data-v-683b5632="" id="when">
                          Закажите экскурсию на любой из доступных дней в календаре
                      </h3>
                      <div id="calendar_days">

                      </div>

                  </section>
              </div>
              <div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
                <h4 class="mb-5"> <?= $excursion->guide_title ?> </h4>
                <div class="d-flex flex-column flex-lg-row align-items-md-center gap-5">
                  <a href="<?= $excursion->getGuideAvatarLink() ?>" class="link d-block flex-shrink-0 w-100 w-lg-auto">
                    <img src="<?= $excursion->getGuideAvatarLink() ?>" alt="image"
                      class="img-fluid rounded-4 object-fit-cover guide__avatar">
                  </a>
                  <div class="flex-grow-1">
                    <p class="mb-0 clr-neutral-500 fs-16"> <?= $excursion->guide_description ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="section-space--sm">
            <div class="bg-neutral-0 rounded-4 py-8 px-6">
              <p class="mb-3 fs-18 fw-medium"> Цена </p>
              <div class="d-flex align-items-start gap-2 mb-6">
                <div class="d-flex gap-3 align-items-center">
                  <span class="material-symbols-outlined mat-icon icon-sell"> </span>
                  <p class="mb-0"> от </p>
                  <h3 class="mb-0"> <?= CurrencyHelper::convertToCurrentCurrency($excursion->getPriceWithDiscount())  ?></h3>
                </div>
                <span class="material-symbols-outlined mat-icon icon-info"> </span>
              </div>
              <div class="list-group about-tab mb-7">
              </div>
              <div class="d-flex align-items-center justify-content-between mb-4">
                <p class="mb-0 clr-neutral-500"> Скидка </p>
                <p class="mb-0 fw-medium"> <?= $excursion->discount ?>% </p>
              </div>
              <div class="d-flex align-items-center justify-content-between mb-4">
                <p class="mb-0 clr-neutral-500">
                    <?php if ($excursion->category == 1) { ?>
                        Индивидуальная экскурсия
                    <?php } else { ?>
                        Групповая экскурсия
                    <?php } ?>
                </p>
              </div>
              <div class="hr-dashed my-4"></div>
              <a href="#calendar"
                class="link d-inline-flex align-items-center gap-2 py-3 px-6 rounded-pill bg-primary-300 clr-neutral-0 :bg-primary-400 :clr-neutral-0 fw-medium w-100 justify-content-center mb-6">
                <span class="d-inline-block"> Забронировать </span>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?= $this->render('_other-excursions', ['excursion_id' => $excursion->id]) ?>
      <footer data-v-4b339b20="" class="pricing__footer">
          <!----><!---->
      </footer>
    </div>
  </div>
  <input type="hidden" id="excursion_id" name="excursion_id" value="<?= $excursion->id ?>">


<style>
    .expage-other-exps {
      margin: 0;
    }
    .calendar-month .month td.available {
        background-color: #2575bf !important;
    }
    .bg-primary-5p ul {
      padding: 0;
    }
    #calendar_days .close {
      display:none;
    }
    .guide__avatar {
      width: 241px !important;
      max-height: 160px;
    }
    .bg-primary-5p {
      padding: 65px 0 0 0;
    }
    .col-xl-4 {
        display: flex;
        flex-direction: column;
    }
    .row.g-4 {
        flex-grow: 1;
    }
    .link.property-gallery img {
        height: 42vh;
        object-fit: cover;
    }
    .exp-selection {
      margin-bottom: 0;
    }
    .bg-primary-5p {
      padding-bottom: 20px;
    }
    .card__submit-btn {
      background: #2575bf;
    }
    .card__submit-btn:hover {
      opacity: 0.8;
      transition: 0.5s;
    }
</style>
