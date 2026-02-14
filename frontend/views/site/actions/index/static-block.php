<?php

use common\models\Faq;
use yii\helpers\ArrayHelper;

$this->registerCssFile('@web/css/tour/fonts/material-icon.css');
$this->registerCssFile('@web/css/tour/new-plugins.css');
$this->registerJsFile('@web/js/tour/plugins.js');
$this->registerJsFile('@web/js/tour/app.js');
/* @var $modelFaq Faq */
?>

<section id="home-blocks">
    <section class="homeBox">
        <section class="advance">
            <div class="advance__list">
                <div class="advance__item advance__item_no_fees">
                    <div class="advance__icon"></div>
                    <p class="advance__text"><?= Yii::t('app', '№1 <br>Сервис') ?></p>
                </div>
                <div class="advance__item advance__item_docs">
                    <div class="advance__icon"></div>
                    <p class="advance__text"><?= Yii::t('app', '21к+ <br> клиентов') ?></p>
                </div>
                <div class="advance__item advance__item_getintouch">
                    <div class="advance__icon"></div>
                    <p class="advance__text"><?= Yii::t('app', '1к+ <br> заказов в день') ?></p>
                </div>
            </div>
        </section>
        <section class="long-advance">
            <?php if (!empty($modelMainPageContent[0]->video_title)) { ?>
                <h2 class="long-advance__title">
                    <?= $modelMainPageContent[0]->video_title; ?>
                </h2>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->video_description)) { ?>
                <p class="long-advance__text">
                    <?= $modelMainPageContent[0]->video_description; ?>
                </p>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->video_link)) { ?>
                <div class="explore-property-section__content">
                    <div class="container">
                        <div class="row">
                        <div class="col-12">
                            <div class="property-showcase bg-neutral-0 p-1 rounded-4 overflow-hidden position-relative z-1">
                            <?php if (!empty($modelMainPageContent[0]->video_background_image)) { ?>
                                <img src="<?= $modelMainPageContent[0]->getVideoBackgroundImage() ?>" alt="image" class="img-fluid w-100 rounded-4 z-n1 border" width="1093" height="615">
                            <?php } else { ?>
                                <img src="<?= Yii::getAlias('@web') ?>/img/background-video-preloader.webp" alt="image" class="img-fluid w-100 rounded-4 z-n1 border" width="1093" height="615">
                            <?php } ?>
                            <a href="<?= $modelMainPageContent[0]->video_link; ?>"
                                class="video-popup link d-grid place-content-center w-14 h-14 rounded-circle bg-tertiary-300 clr-neutral-900 z-2 position-absolute position-center">
                                <span class="material-symbols-rounded mat-icon solid fs-36 icon-play-arrow"> </span>
                            </a>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <div class="long-advance__list long-advance__list_active">
                <div class="long-advance__item long-advance__item_chip">
                    <?php if (!empty($modelMainPageContent[0]->item1_title_after_video) || !empty($modelMainPageContent[0]->item1_description_after_video)) { ?>
                        <div class="long-advance__info">
                            <?php if (!empty($modelMainPageContent[0]->item1_title_after_video)) { ?>
                                <div class="long-advance__subtitle">
                                    <?= $modelMainPageContent[0]->item1_title_after_video; ?>
                                </div>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->item1_description_after_video)) { ?>
                                <p class="long-advance__text">
                                    <?= $modelMainPageContent[0]->item1_description_after_video; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->item1_image_after_video)) { ?>
                        <div class="long-advance__icon">
                            <img src="<?= $modelMainPageContent[0]->getFirstItemImageAfterVideo() ?>" alt="icon-1">
                        </div>
                    <?php } ?>
                </div>
                <div class="long-advance__item long-advance__item_ux">
                    <?php if (!empty($modelMainPageContent[0]->item2_title_after_video) || !empty($modelMainPageContent[0]->item2_description_after_video)) { ?>
                        <div class="long-advance__info">
                            <?php if (!empty($modelMainPageContent[0]->item2_title_after_video)) { ?>
                                <div class="long-advance__subtitle">
                                       <?= $modelMainPageContent[0]->item2_title_after_video; ?>
                                </div>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->item2_description_after_video)) { ?>
                                <p class="long-advance__text">
                                    <?= $modelMainPageContent[0]->item2_description_after_video; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->item2_image_after_video)) { ?>
                        <div class="long-advance__icon">
                            <img src="<?= $modelMainPageContent[0]->getSecondItemImageAfterVideo() ?>" alt="icon-2">
                        </div>
                    <?php } ?>
                </div>
                <div class="long-advance__item long-advance__item_hotels">
                    <?php if (!empty($modelMainPageContent[0]->item3_title_after_video) || !empty($modelMainPageContent[0]->item3_description_after_video)) { ?>
                        <div class="long-advance__info">
                            <?php if (!empty($modelMainPageContent[0]->item3_title_after_video)) { ?>
                                <div class="long-advance__subtitle">
                                    <?= $modelMainPageContent[0]->item3_title_after_video; ?>
                                </div>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->item3_description_after_video)) { ?>
                                <p class="long-advance__text">
                                    <?= $modelMainPageContent[0]->item3_description_after_video; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->item3_image_after_video)) { ?>
                        <div class="long-advance__icon">
                            <img src="<?= $modelMainPageContent[0]->getThirdItemImageAfterVideo() ?>" alt="icon-3">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <!-- <section
                class="working-overview-swiper working-overview-swiper_no-padding-bottom working-overview-swiper_active">
            <h2 class="working-overview-swiper__title">Как это работает?</h2>
            <p class="working-overview-swiper__text">
                Наш сервис максимально удобный и функциональный для наших клиентов
            </p>
            <div class="working-overview-swiper__tabs-scroll">
                <div class="working-overview-swiper__tabs">
                    <button class="">

                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                             xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 458.018 458.018"
                             style="enable-background:new 0 0 458.018 458.018;" xml:space="preserve">
                            <g>
                                <g>
                                    <g>
                                        <path
                                                d="M307.631,425.737h0.002c0,1.551-1.262,2.813-2.814,2.813H36.111c-1.552,0-2.814-1.262-2.814-2.813V32.282
                                          				c0-1.552,1.262-2.814,2.814-2.814h268.708c1.552,0,2.814,1.262,2.814,2.814v27.411l29.442-28.412
                                          				C336.543,13.943,322.283,0,304.819,0H36.111C18.311,0,3.829,14.481,3.829,32.282v393.455c0,17.799,14.481,32.281,32.281,32.281
                                          				h268.708c17.8,0,32.281-14.481,32.281-32.281V287.234l-29.468,29.467V425.737z" />
                                        <path d="M55.319,345.509c0,8.137,6.597,14.734,14.734,14.734h51.527c-5.48-8.721-7.756-19.103-6.32-29.467H70.053v-0.001
                                          				C61.916,330.775,55.319,337.372,55.319,345.509z" />
                                        <path
                                                d="M131.134,256.828H70.053c-8.137,0-14.734,6.597-14.734,14.734s6.597,14.734,14.734,14.734h54.697L131.134,256.828z" />
                                        <path d="M184.444,182.882H70.053c-8.137,0-14.734,6.597-14.734,14.734c0,8.137,6.597,14.734,14.734,14.734h84.923
                                          				L184.444,182.882z" />
                                        <path d="M258.39,108.936H70.053c-8.137,0-14.734,6.597-14.734,14.734c0,8.137,6.597,14.734,14.734,14.734h158.869L258.39,108.936
                                          				z" />
                                        <path
                                                d="M436.809,60.304c-24.123-24.836-63.396-24.718-87.457-0.657c-13.58,13.58-174.931,174.931-182.482,182.483
                                          				c-1.947,1.946-3.375,4.5-3.982,7.299l-18.249,84.244c-1.045,4.823,0.389,9.944,3.982,13.538c3.569,3.57,8.682,5.034,13.538,3.982
                                          				l84.244-18.249c2.772-0.601,5.386-2.066,7.299-3.982l182.482-182.483C460.105,122.56,460.065,84.236,436.809,60.304z
                                          				 M178.283,317.548l7.686-35.482l27.796,27.796L178.283,317.548z M415.347,125.642L243.283,297.706l-45.158-45.159L370.188,80.483
                                          				c12.872-12.873,33.93-12.445,46.257,1.154C427.758,94.102,427.506,113.483,415.347,125.642z" />
                                    </g>
                                </g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                        </svg>
                        1. Заполнить форму <span class="working-overview-swiper__tabs-description">указать что вы
                            ищете</span>
                    </button>
                    <button class="">
                        <!DOCTYPE svg
                        PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">
                        <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                             xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="459.428px"
                             height="459.428px" viewBox="0 0 459.428 459.428"
                             style="enable-background:new 0 0 459.428 459.428;" xml:space="preserve">
                            <g>
                                <path d="M349.792,157.708l-19.856,19.856c9.316,17.136,14.62,36.652,14.62,57.459c0,66.232-53.924,120.156-120.156,120.156
                     		s-120.156-53.924-120.156-120.156c0-66.232,53.924-120.156,120.156-120.156c20.808,0,40.324,5.304,57.459,14.62l19.856-19.856
                     		c-22.508-13.94-48.96-21.964-77.316-21.964c-81.26,0-147.356,66.096-147.356,147.356S143.14,382.38,224.4,382.38
                     		s147.356-66.096,147.356-147.355C371.756,206.669,363.731,180.217,349.792,157.708z M294.644,212.925l-23.868,23.801
                     		c-0.884,24.887-21.283,44.742-46.375,44.742c-25.636,0-46.444-20.807-46.444-46.443c0-25.092,19.856-45.492,44.744-46.375
                     		l23.868-23.8c-7.004-2.244-14.416-3.468-22.167-3.468c-40.596,0-73.644,33.048-73.644,73.644s33.048,73.645,73.644,73.645
                     		s73.644-33.049,73.644-73.645C298.044,227.34,296.888,219.861,294.644,212.925z M416.771,119.629l-19.855,19.856
                     		c15.708,28.288,24.684,60.86,24.684,95.54c0,108.732-88.468,197.201-197.2,197.201S27.2,343.757,27.2,235.024
                     		c0-108.732,88.468-197.2,197.2-197.2c34.68,0,67.251,8.976,95.54,24.684l19.856-19.856C306.067,22.321,266.56,10.625,224.4,10.625
                     		C100.64,10.625,0,111.265,0,235.024s100.64,224.4,224.4,224.4s224.4-100.641,224.4-224.4
                     		C448.8,192.865,437.104,153.357,416.771,119.629z M387.301,120.207l-25.963-2.883L233.431,245.226
                     		c-5.311,5.311-13.92,5.311-19.231,0c-5.311-5.312-5.311-13.92,0-19.231L342.101,98.093l-2.883-25.962l72.128-72.128l9.615,38.468
                     		l38.467,9.615L387.301,120.207z" />
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                        </svg>
                        2. Выбрать тур <span class="working-overview-swiper__tabs-description">который Вам
                            подходит</span>
                    </button>
                    <button class="">

                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                             xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512"
                             style="enable-background:new 0 0 512 512;" xml:space="preserve">
                            <g>
                                <g>
                                    <path
                                            d="M443.103,71.306H416.76V44.963c0-5.142-4.167-9.31-9.31-9.31h-26.342V9.31c0-5.142-4.167-9.31-9.31-9.31h-302.9
                                 			c-5.143,0-9.31,4.169-9.31,9.31v422.074c0,5.142,4.167,9.31,9.31,9.31H95.24v26.342c0,5.142,4.167,9.31,9.31,9.31h26.342v26.342
                                 			c0,5.142,4.167,9.31,9.31,9.31h302.9c5.143,0,9.31-4.169,9.31-9.31V80.616C452.413,75.474,448.246,71.306,443.103,71.306z
                                 			 M78.208,422.074V18.621h284.279v403.453H78.208z M113.862,457.726v-17.032h257.935c5.143,0,9.31-4.169,9.31-9.31V54.274h17.033
                                 			v403.453H113.862z M433.792,493.379H149.513v-17.032H407.45c5.143,0,9.31-4.169,9.31-9.31V89.927h17.032V493.379z" />
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M271.292,95.592H169.404c-5.143,0-9.31,4.169-9.31,9.31s4.167,9.31,9.31,9.31h101.887c5.143,0,9.31-4.169,9.31-9.31
                                 			S276.435,95.592,271.292,95.592z" />
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M313.448,141.771h-186.2c-5.143,0-9.31,4.169-9.31,9.31s4.167,9.31,9.31,9.31h186.2c5.143,0,9.31-4.169,9.31-9.31
                                 			S318.59,141.771,313.448,141.771z" />
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M313.448,187.948h-186.2c-5.143,0-9.31,4.169-9.31,9.31s4.167,9.31,9.31,9.31h186.2c5.143,0,9.31-4.169,9.31-9.31
                                 			S318.59,187.948,313.448,187.948z" />
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M313.448,234.125h-186.2c-5.143,0-9.31,4.169-9.31,9.31s4.167,9.31,9.31,9.31h186.2c5.143,0,9.31-4.169,9.31-9.31
                                 			S318.59,234.125,313.448,234.125z" />
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M313.448,280.303h-186.2c-5.143,0-9.31,4.169-9.31,9.31s4.167,9.31,9.31,9.31h186.2c5.143,0,9.31-4.169,9.31-9.31
                                 			S318.59,280.303,313.448,280.303z" />
                                </g>
                            </g>
                            <g>
                                <g>
                                    <path d="M313.448,326.48h-186.2c-5.143,0-9.31,4.169-9.31,9.31s4.167,9.31,9.31,9.31h186.2c5.143,0,9.31-4.169,9.31-9.31
                                 			S318.59,326.48,313.448,326.48z" />
                                </g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                            <g>
                            </g>
                        </svg>
                        3. Указать информацию <span class="working-overview-swiper__tabs-description">заполнить
                            небольшую форму</span>
                    </button>
                    <button class="">
                        <svg version="1.1" id="Uploaded to svgrepo.com" xmlns="http://www.w3.org/2000/svg"
                             xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="32px" height="32px"
                             viewBox="0 0 32 32" style="enable-background:new 0 0 32 32;" xml:space="preserve">
                            <style type="text/css">
                                .open_een {
                                    fill: #0B1719;
                                }
                            </style>
                            <g>
                                <g>
                                    <path class="open_een" d="M28.5,26h-25C2.673,26,2,25.327,2,24.5v-14C2,10.224,2.224,10,2.5,10H29V7.5C29,7.224,28.776,7,28.5,7
                           			h-25C3.224,7,3,7.224,3,7.5C3,7.776,2.776,8,2.5,8S2,7.776,2,7.5C2,6.673,2.673,6,3.5,6h25C29.327,6,30,6.673,30,7.5v3
                           			c0,0.276-0.224,0.5-0.5,0.5H3v13.5C3,24.776,3.224,25,3.5,25h25c0.276,0,0.5-0.224,0.5-0.5v-11c0-0.276,0.224-0.5,0.5-0.5
                           			s0.5,0.224,0.5,0.5v11C30,25.327,29.327,26,28.5,26z" />
                                    <path class="open_een" d="M7.5,17h-1C5.673,17,5,16.327,5,15.5v-1C5,13.673,5.673,13,6.5,13h1C8.327,13,9,13.673,9,14.5v1
                           			C9,16.327,8.327,17,7.5,17z M6.5,14C6.224,14,6,14.224,6,14.5v1C6,15.776,6.224,16,6.5,16h1C7.776,16,8,15.776,8,15.5v-1
                           			C8,14.224,7.776,14,7.5,14H6.5z" />
                                    <path class="open_een"
                                          d="M8.5,23h-3C5.224,23,5,22.776,5,22.5S5.224,22,5.5,22h3C8.776,22,9,22.224,9,22.5S8.776,23,8.5,23z" />
                                    <path class="open_een" d="M14.5,23h-3c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h3c0.276,0,0.5,0.224,0.5,0.5
                           			S14.776,23,14.5,23z" />
                                    <path class="open_een" d="M20.5,23h-3c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h3c0.276,0,0.5,0.224,0.5,0.5
                           			S20.776,23,20.5,23z" />
                                    <path class="open_een" d="M26.5,23h-3c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h3c0.276,0,0.5,0.224,0.5,0.5
                           			S26.776,23,26.5,23z" />
                                    <path class="open_een" d="M20.5,20h-15C5.224,20,5,19.776,5,19.5S5.224,19,5.5,19h15c0.276,0,0.5,0.224,0.5,0.5S20.776,20,20.5,20
                           			z" />
                                </g>
                                <g>
                                    <path class="open_een" d="M28.5,26h-25C2.673,26,2,25.327,2,24.5v-14C2,10.224,2.224,10,2.5,10H29V7.5C29,7.224,28.776,7,28.5,7
                           			h-25C3.224,7,3,7.224,3,7.5C3,7.776,2.776,8,2.5,8S2,7.776,2,7.5C2,6.673,2.673,6,3.5,6h25C29.327,6,30,6.673,30,7.5v3
                           			c0,0.276-0.224,0.5-0.5,0.5H3v13.5C3,24.776,3.224,25,3.5,25h25c0.276,0,0.5-0.224,0.5-0.5v-11c0-0.276,0.224-0.5,0.5-0.5
                           			s0.5,0.224,0.5,0.5v11C30,25.327,29.327,26,28.5,26z" />
                                    <path class="open_een" d="M7.5,17h-1C5.673,17,5,16.327,5,15.5v-1C5,13.673,5.673,13,6.5,13h1C8.327,13,9,13.673,9,14.5v1
                           			C9,16.327,8.327,17,7.5,17z M6.5,14C6.224,14,6,14.224,6,14.5v1C6,15.776,6.224,16,6.5,16h1C7.776,16,8,15.776,8,15.5v-1
                           			C8,14.224,7.776,14,7.5,14H6.5z" />
                                    <path class="open_een"
                                          d="M8.5,23h-3C5.224,23,5,22.776,5,22.5S5.224,22,5.5,22h3C8.776,22,9,22.224,9,22.5S8.776,23,8.5,23z" />
                                    <path class="open_een" d="M14.5,23h-3c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h3c0.276,0,0.5,0.224,0.5,0.5
                           			S14.776,23,14.5,23z" />
                                    <path class="open_een" d="M20.5,23h-3c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h3c0.276,0,0.5,0.224,0.5,0.5
                           			S20.776,23,20.5,23z" />
                                    <path class="open_een" d="M26.5,23h-3c-0.276,0-0.5-0.224-0.5-0.5s0.224-0.5,0.5-0.5h3c0.276,0,0.5,0.224,0.5,0.5
                           			S26.776,23,26.5,23z" />
                                    <path class="open_een" d="M20.5,20h-15C5.224,20,5,19.776,5,19.5S5.224,19,5.5,19h15c0.276,0,0.5,0.224,0.5,0.5S20.776,20,20.5,20
                           			z" />
                                </g>
                            </g>
                        </svg>4. Оплатить <span class="working-overview-swiper__tabs-description">удобным
                            способом</span>
                    </button>
                    <button>

                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 469.635 469.635"
                             xmlns:xlink="http://www.w3.org/1999/xlink" enable-background="new 0 0 469.635 469.635">
                            <g>
                                <path
                                        d="m84.716,207.572l-24.022-.072c-0.609,0-1.104-0.496-1.104-1.106v-119.638c0-2.841-1.605-5.438-4.146-6.708l-27.235-13.618 27.235-13.617c2.54-1.27 4.146-3.867 4.146-6.708v-30c0-0.609 0.495-1.104 1.104-1.104h331.749c0.609,0 1.104,0.496 1.104,1.104v168.967c0,4.142 3.357,7.5 7.5,7.5s7.5-3.358 7.5-7.5v-168.968c0-8.88-7.225-16.104-16.104-16.104h-331.749c-8.88,0-16.104,7.225-16.104,16.104v25.365l-36.506,18.253c-2.54,1.27-4.146,3.867-4.146,6.708s1.604,5.438 4.146,6.708l36.506,18.253v115.003c0,8.881 7.225,16.106 16.082,16.106l23.999,.072c4.154,0 7.51-3.343 7.522-7.478 0.013-4.142-3.336-7.51-7.477-7.522z" />
                                <path
                                        d="m465.696,245.955c0-21.165-17.219-38.383-38.383-38.383l-93.894,.001c16.563-30.455 25.578-68.276 25.578-108.058 0-21.165-17.219-38.383-38.383-38.383s-38.383,17.218-38.383,38.383c0,59.583-48.474,108.057-108.057,108.057h-59.482c-4.143,0-7.5,3.358-7.5,7.5v247.063c0,4.142 3.357,7.5 7.5,7.5h59.482c4.143,0 7.5-3.358 7.5-7.5v-239.798c64.374-3.89 115.557-57.487 115.557-122.822 0-12.894 10.489-23.383 23.383-23.383s23.383,10.489 23.383,23.383c0,42.128-10.673,81.714-30.052,111.465-1.502,2.306-1.621,5.249-0.31,7.668s3.842,3.926 6.594,3.926l107.083-.002c12.894,0 23.383,10.49 23.383,23.383s-10.489,23.383-23.383,23.383h-37.948c-4.143,0-7.5,3.358-7.5,7.5s3.357,7.5 7.5,7.5h25.299c12.894,0 23.383,10.489 23.383,23.383s-10.489,23.383-23.383,23.383h-25.299c-4.143,0-7.5,3.358-7.5,7.5s3.357,7.5 7.5,7.5h12.649c12.894,0 23.383,10.489 23.383,23.383s-10.489,23.383-23.383,23.383h-12.649c-4.143,0-7.5,3.358-7.5,7.5s3.357,7.5 7.5,7.5c12.894,0 23.383,10.489 23.383,23.383s-10.489,23.383-23.383,23.383h-185.188c-4.143,0-7.5,3.358-7.5,7.5s3.357,7.5 7.5,7.5h185.189c21.164,0 38.383-17.218 38.383-38.383 0-10.258-4.045-19.589-10.624-26.482 13.674-5.878 23.273-19.481 23.273-35.284 0-10.258-4.045-19.589-10.624-26.482 13.674-5.878 23.273-19.481 23.273-35.283 0-10.258-4.045-19.589-10.624-26.482 13.675-5.88 23.274-19.483 23.274-35.285zm-299.02,208.68h-44.482v-232.063h44.482v232.063z" />
                                <path
                                        d="m366.865,432.135v-187.062c0-4.142-3.357-7.5-7.5-7.5s-7.5,3.358-7.5,7.5v187.062c0,4.142 3.357,7.5 7.5,7.5s7.5-3.358 7.5-7.5z" />
                            </g>
                        </svg>
                        5. Получить ваучер <span class="working-overview-swiper__tabs-description">на почту и в
                            личном кабинете</span>
                    </button>
                </div>
            </div>
            <div
                    class="swiper swiper-coverflow swiper-3d swiper-initialized swiper-horizontal swiper-pointer-events working-overview-swiper__swiper">
                <div class="swiper-button-prev swiper-button-prev-rotate">

                    <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 490.037 490.037"
                         style="enable-background:new 0 0 490.037 490.037;" xml:space="preserve">
                        <path d="M91.483,490.019l153.535-160.332l153.535,160.332l91.483-91.439l-69.81-72.906l69.81-69.775L245.019,0.019L0,255.898
	l69.81,69.775L0,398.58L91.483,490.019z M42.905,255.434L245.019,44.346l202.114,211.089l-48.1,48.07L245.019,142.678
	L91.004,303.504L42.905,255.434z M245.019,187.02l202.114,211.081l-48.1,48.085L245.019,285.345L91.004,446.186l-48.1-48.085
	L245.019,187.02z" />
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                    </svg>
                </div>
                <div class="swiper-button-next swiper-button-next-rotate">

                    <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 490.037 490.037"
                         style="enable-background:new 0 0 490.037 490.037;" xml:space="preserve">
                        <path d="M91.483,490.019l153.535-160.332l153.535,160.332l91.483-91.439l-69.81-72.906l69.81-69.775L245.019,0.019L0,255.898
	l69.81,69.775L0,398.58L91.483,490.019z M42.905,255.434L245.019,44.346l202.114,211.089l-48.1,48.07L245.019,142.678
	L91.004,303.504L42.905,255.434z M245.019,187.02l202.114,211.081l-48.1,48.085L245.019,285.345L91.004,446.186l-48.1-48.085
	L245.019,187.02z" />
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                        <g>
                        </g>
                    </svg>
                </div>
                <div class="swiper-wrapper">
                    <div class="swiper-slide working-overview-swiper__slide swiper-slide-visible">
                        <img class="swiper-lazy swiper-lazy-loaded" alt="step" src="/img/step-1.svg">
                    </div>
                    <div class="swiper-slide working-overview-swiper__slide swiper-slide-visible">
                        <img class="swiper-lazy swiper-lazy-loaded" alt="step" src="/img/step-2.svg">
                    </div>
                    <div class="swiper-slide working-overview-swiper__slide swiper-slide-visible">
                        <img class="swiper-lazy swiper-lazy-loaded" alt="step" src="/img/step-3.svg">
                    </div>
                    <div class="swiper-slide working-overview-swiper__slide swiper-slide-visible">
                        <img class="swiper-lazy swiper-lazy-loaded" alt="step" src="/img/step-4.svg">
                    </div>
                    <div class="swiper-slide working-overview-swiper__slide swiper-slide-visible">
                        <img class="swiper-lazy swiper-lazy-loaded" alt="step" src="/img/step-5.svg">
                    </div>
                </div>
            </div>
        </section> -->
        <?php if (!empty($modelMainPageContent[0]->title_faq) || !empty($modelFaq)) { ?>
            <section id="faq" class="faq">
                <div class="faq-section">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <div class="faq-title text-center pb-3">
                                    <?php if (!empty($modelMainPageContent[0]->title_faq)) { ?>
                                        <h2 class="faq__title">
                                            <?= $modelMainPageContent[0]->title_faq; ?>
                                        </h2>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-md-6 offset-md-3">
                                <div class="faq" id="accordion">
                                    <?php $i = 0 ?>
                                    <?php foreach ($modelFaq as $key => $item) { ?>
                                        <?php if ($item->category == 1) { ?>
                                            <?php $i++; ?>
                                            <?php if ($i < 6) { ?>
                                                <div class="card" style="<?= $style ?>">
                                                    <div class="card-header" id="faqHeading-<?= $i ?>">
                                                        <div class="mb-0">
                                                            <h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-<?= $i ?>"
                                                                data-aria-expanded="true" data-aria-controls="faqCollapse-<?= $i ?>">
                                                                <span class="badge"><?= $i ?></span><?= $item->title ?>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                    <div id="faqCollapse-<?= $i ?>" class="collapse" aria-labelledby="faqHeading-<?= $i ?>"
                                                         data-parent="#accordion">
                                                        <div class="card-body">
                                                            <?= $item->desc; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <?php
                        $faqWithFirstCategory = array_filter($modelFaq, function($element) {
                            return $element['category'] == 1;
                        });
                        if (count($faqWithFirstCategory) > 5) {
                            ?>
                            <div class="row block__more-answers-button">
                                <a href="#" class="btn-more__answers unique-hover-btn" id="btn-more__answers"><?= Yii::t('app', 'Показать еще') ?></a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </section>
        <?php } ?>
        <section class="computation computation_active computation_white-bg computation_with-padding-bottom">
            <?php if (!empty($modelMainPageContent[0]->title_free)) { ?>
                <h2 class="computation__title computation__title_gray computation__title_business">
                    <?= $modelMainPageContent[0]->title_free; ?>
                </h2>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->item1_title_free) || isset($modelMainPageContent[0]->item1_price_free) || !empty($modelMainPageContent[0]->item2_title_free) || isset($modelMainPageContent[0]->item2_price_free) || !empty($modelMainPageContent[0]->item3_title_free) || isset($modelMainPageContent[0]->item3_price_free)) { ?>
                <div class="computation__items computation__items_with-padding-top">
                    <div class="computation__item">
                        <?php if (!empty($modelMainPageContent[0]->item1_title_free)) { ?>
                            <div class="computation__subtitle">
                                <?= $modelMainPageContent[0]->item1_title_free; ?>
                            </div>
                        <?php } ?>
                        <?php if (isset($modelMainPageContent[0]->item1_price_free)) { ?>
                            <div class="computation__value">
                                <?= $modelMainPageContent[0]->item1_price_free; ?>
                                <span class="computation__rubsign">$</span>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="computation__item">
                        <?php if (!empty($modelMainPageContent[0]->item2_title_free)) { ?>
                            <div class="computation__subtitle">
                                <?= $modelMainPageContent[0]->item2_title_free; ?>
                            </div>
                        <?php } ?>
                        <?php if (isset($modelMainPageContent[0]->item2_price_free)) { ?>
                            <div class="computation__value">
                                <?= $modelMainPageContent[0]->item2_price_free; ?>
                                <span class="computation__rubsign">$</span>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="computation__item">
                        <?php if (!empty($modelMainPageContent[0]->item3_title_free)) { ?>
                            <div class="computation__subtitle">
                                <?= $modelMainPageContent[0]->item3_title_free; ?>
                            </div>
                        <?php } ?>
                        <?php if (isset($modelMainPageContent[0]->item3_price_free)) { ?>
                            <div class="computation__value">
                                <?= $modelMainPageContent[0]->item3_price_free; ?>
                                <span class="computation__rubsign">$</span>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->five_block_desc)) { ?>
                <p class="computation__bottomDescription">
                    <?= $modelMainPageContent[0]->five_block_desc; ?>
                </p>
            <?php } ?>
        </section>
        <section class="signup">
            <?php if (!empty($modelMainPageContent[0]->title_before_airplane)) { ?>
                <h3 class="signup__title">
                    <?= $modelMainPageContent[0]->title_before_airplane ?>
                </h3>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->description_before_airplane)) { ?>
                <div class="signup__text">
                    <?= $modelMainPageContent[0]->description_before_airplane ?>
                </div>
            <?php } ?>
            <?php if (Yii::$app->user->isGuest) { ?>
                <form class="signup__form">
                    <input type="text" class="signup__input btn-open-popup-registry" value="" placeholder="<?= Yii::t('app', 'введите email') ?>">
                    <button type="button" class="button contained primary signup__button btn-open-popup-registry unique-hover-btn"><?= Yii::t('app', 'Создать аккаунт') ?>
                    </button>
                </form>
            <?php } else { ?>
                <form class="signup__form">
                    <input type="text" class="signup__input" onclick="document.getElementById('home-form-user-signup__button').click();" placeholder="<?= Yii::t('app', 'введите email') ?>">
                    <a href="/user/index" type="button" id="home-form-user-signup__button" class="button contained primary signup__button unique-hover-btn"><?= Yii::t('app', 'Создать аккаунт') ?></a>
                </form>
            <?php } ?>
        </section>
        <div class="ruled__placer"></div>
        <section class="ruled ruled_active">
            <?php if (!empty($modelMainPageContent[0]->title_after_airplane)) { ?>
                <h2 class="ruled__title">
                    <?= $modelMainPageContent[0]->title_after_airplane; ?>
                </h2>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->description_after_airplane)) { ?>
                <p class="ruled__text">
                    <?= $modelMainPageContent[0]->description_after_airplane; ?>
                </p>
            <?php } ?>
            <div class="ruled__advance">
                <div class="ruled__working">
                    <?php if (!empty($modelMainPageContent[0]->seven_block_first_item_image)) { ?>
                        <div class="ruled__icon">
                            <div class="ruled__inner ruled__inner_booking">
                                <img src="<?= $modelMainPageContent[0]->getSevenBlockFirstItemImage() ?>" alt="control-image">
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->airplane_item1_title)) { ?>
                        <div class="ruled__subtitle">
                            <?= $modelMainPageContent[0]->airplane_item1_title; ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->airplane_item1_description)) { ?>
                        <div class="ruled__text">
                            <?= $modelMainPageContent[0]->airplane_item1_description; ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="ruled__working">
                    <?php if (!empty($modelMainPageContent[0]->seven_block_second_item_image)) { ?>
                        <div class="ruled__icon">
                            <div class="ruled__inner ruled__inner_self-comfortable">
                                <img src="<?= $modelMainPageContent[0]->getSevenBlockSecondItemImage() ?>" alt="comfortable-image">
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->airplane_item2_title)) { ?>
                        <div class="ruled__subtitle">
                            <?= $modelMainPageContent[0]->airplane_item2_title; ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->airplane_item2_description)) { ?>
                        <div class="ruled__text">
                            <?= $modelMainPageContent[0]->airplane_item2_description; ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="ruled__working">
                    <?php if (!empty($modelMainPageContent[0]->seven_block_third_item_image)) { ?>
                        <div class="ruled__icon">
                            <div class="ruled__inner ruled__inner_expenses">
                                <img src="<?= $modelMainPageContent[0]->getSevenBlockThirdItemImage() ?>" alt="expenses-image">
                            </div>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->airplane_item3_title)) { ?>
                        <div class="ruled__subtitle">
                            <?= $modelMainPageContent[0]->airplane_item3_title; ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->airplane_item3_description)) { ?>
                        <div class="ruled__text">
                            <?= $modelMainPageContent[0]->airplane_item3_description; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php if (!empty($modelMainPageContent[0]->six_block_image)) { ?>
                <span class="ruled__image"><img src="<?= $modelMainPageContent[0]->getSixBlockImage() ?>" alt="ruled-image"></span>
            <?php } ?>
        </section>
        <section class="comfortable-for-employee">
            <?php if (!empty($modelMainPageContent[0]->eight_block_image)) { ?>
                <i class="comfortable-for-employee__3d-logo">
                    <img src="<?= $modelMainPageContent[0]->getEightBlockImage() ?>" alt="employee-3d-image">
                </i>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->title_economy) || !empty($modelMainPageContent[0]->description_economy)) { ?>
                <div class="comfortable-for-employee__inner">
                    <div class="comfortable-for-employee__content">
                        <?php if (!empty($modelMainPageContent[0]->title_economy)) { ?>
                            <h2 class="comfortable-for-employee__title">
                                <?= $modelMainPageContent[0]->title_economy; ?>
                            </h2>
                        <?php } ?>
                        <?php if (!empty($modelMainPageContent[0]->description_economy)) { ?>
                            <div class="comfortable-for-employee__text">
                                <?= $modelMainPageContent[0]->description_economy; ?>
                            </div>
                        <?php } ?>
                        <a href="#order-form" class="button contained accent comfortable-for-employee__action unique-hover-btn"><?= Yii::t('app', 'Начать поиск') ?></a>
                    </div>
                </div>
            <?php } ?>
        </section>
        <section class="getintouch">
            <?php if (!empty($modelMainPageContent[0]->title_after_economy)) { ?>
                <h3 class="getintouch__title">
                    <?= $modelMainPageContent[0]->title_after_economy; ?>
                </h3>
            <?php } ?>
            <?php if (!empty($modelMainPageContent[0]->description_after_economy)) { ?>
                <div class="getintouch__text">
                    <?= $modelMainPageContent[0]->description_after_economy; ?>
                </div>
            <?php } ?>
            <?php
            $hasData = !empty($modelMainPageContent[0]->message1_item1) || !empty($modelMainPageContent[0]->message2_item1) || !empty($modelMainPageContent[0]->message3_item1) ||
                !empty($modelMainPageContent[0]->message1_item2) || !empty($modelMainPageContent[0]->message2_item2) ||
                !empty($modelMainPageContent[0]->message1_item3) || !empty($modelMainPageContent[0]->message2_item3) || !empty($modelMainPageContent[0]->message3_item3) || !empty($modelMainPageContent[0]->message4_item3) ||
                !empty($modelMainPageContent[0]->message1_item4) || !empty($modelMainPageContent[0]->message2_item4) || !empty($modelMainPageContent[0]->message3_item4) || !empty($modelMainPageContent[0]->message1_item5) ||
                !empty($modelMainPageContent[0]->message2_item5) || !empty($modelMainPageContent[0]->message3_item5) || !empty($modelMainPageContent[0]->message1_item6) || !empty($modelMainPageContent[0]->message2_item6) ||
                !empty($modelMainPageContent[0]->message3_item6) || !empty($modelMainPageContent[0]->message1_item7) || !empty($modelMainPageContent[0]->message2_item7) || !empty($modelMainPageContent[0]->message3_item7);

            if ($hasData) {
            ?>
                <div class="getintouch__carousel">
                    <?php if (!empty($modelMainPageContent[0]->message1_item1) || !empty($modelMainPageContent[0]->message2_item1) || !empty($modelMainPageContent[0]->message3_item1)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(1497.45px, 33.5563px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item1)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item1; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item1)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item1; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message3_item1)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message3_item1; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->message1_item2) || !empty($modelMainPageContent[0]->message2_item2)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(1825.83px, 27.4854px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item2)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item2; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item2)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item2; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->message1_item3) || !empty($modelMainPageContent[0]->message2_item3) || !empty($modelMainPageContent[0]->message3_item3) || !empty($modelMainPageContent[0]->message4_item3)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(-145.8px, -3.85545px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item3)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item3; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item3)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item3; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message3_item3)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message3_item3; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message4_item3)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message4_item3; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->message1_item4) || !empty($modelMainPageContent[0]->message2_item4) || !empty($modelMainPageContent[0]->message3_item4)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(182.85px, -31.6517px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item4)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item4; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item4)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item4; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message3_item4)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message3_item4; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->message1_item5) || !empty($modelMainPageContent[0]->message2_item5) || !empty($modelMainPageContent[0]->message3_item5)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(511.5px, -30.3475px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item5)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item5; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item5)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item5; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message3_item5)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message3_item5; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->message1_item6) || !empty($modelMainPageContent[0]->message2_item6) || !empty($modelMainPageContent[0]->message3_item6)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(840.15px, -1.14197px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item6)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item6; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item6)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item6; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message3_item6)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message3_item6; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($modelMainPageContent[0]->message1_item7) || !empty($modelMainPageContent[0]->message2_item7) || !empty($modelMainPageContent[0]->message3_item7)) { ?>
                        <div class="getintouch__carousel-item" style="transform: translate(1168.8px, 29.1135px);">
                            <?php if (!empty($modelMainPageContent[0]->message1_item7)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message1_item7; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message2_item7)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message2_item7; ?>
                                </p>
                            <?php } ?>
                            <?php if (!empty($modelMainPageContent[0]->message3_item7)) { ?>
                                <p class="getintouch__carousel-message">
                                    <?= $modelMainPageContent[0]->message3_item7; ?>
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
        <section class="startnow">
            <div class="startnow__block">
                <?php if (!empty($modelMainPageContent[0]->title_create_account)) { ?>
                    <h3 class="startnow__title">
                        <?= $modelMainPageContent[0]->title_create_account; ?>
                    </h3>
                <?php } ?>
                <?php if (!empty($modelMainPageContent[0]->description_create_account)) { ?>
                    <div class="startnow__text">
                        <?= $modelMainPageContent[0]->description_create_account; ?>
                    </div>
                <?php } ?>
                <?php if (Yii::$app->user->isGuest) { ?>
                    <form class="startnow__form">
                        <input type="email" class="startnow__input btn-open-popup-registry" placeholder="<?= Yii::t('app', 'введите email') ?>" value="">
                        <button type="button" class="button contained accent startnow__button btn-open-popup-registry unique-hover-btn"><?= Yii::t('app', 'Создать аккаунт') ?>
                        </button>
                    </form>
                <?php } else { ?>
                    <form class="startnow__form">
                        <input type="email" class="startnow__input" onclick="document.getElementById('home-form-user-signup__button').click();" placeholder="<?= Yii::t('app', 'введите email') ?>" value="">
                        <a href="/user/index" type="button" class="button contained accent startnow__button unique-hover-btn"><?= Yii::t('app', 'Создать аккаунт') ?>
                        </a>
                    </form>
                <?php } ?>
            </div>
        </section>
    </section>
</section>

<style>
    .explore-property-section__content {
        position: relative;
        isolation: isolate;
        margin: 20px 0 0 0;
    }
    .explore-property-section__content::after {
        content: "";
        position: absolute;
        inset-block-start: 50%;
        inset-block-end: 0;
        inset-inline: 0;
        background-color: hsl(var(--neutral-1000));
        z-index: -1;
    }
    .place-content-center {
        place-content: center;
    }
    .position-center {
        inset-inline-start: 50%;
        inset-block-start: 50%;
        transform: translate(-50%, -50%);
    }
    .clr-neutral-900 {
        color: hsl(0deg 0% 100%);
    }
    .bg-tertiary-300 {
        background-color: var(--second-red-color);
        border: 1px solid #fff;
    }
    .border {
        border: 1px solid var(--second-red-color);
    }
    .h-14 {
        height: 4.5rem;
    }
    .w-14 {
        width: 4.5rem;
    }
    .explore-property-section__content .container, .container-fluid, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 0;
        width: 100%;
        padding-right: calc(var(--bs-gutter-x) * .5);
        padding-left: calc(var(--bs-gutter-x) * .5);
        margin-right: auto;
        margin-left: auto;
    }
    @media (min-width: 576px) {
        .container, .container-sm {
            max-width: 540px;
        }
    }
    @media (min-width: 768px) {
        .container, .container-md, .container-sm {
            max-width: 720px;
        }
    }
    @media (min-width: 992px) {
        .container, .container-lg, .container-md, .container-sm {
            max-width: 960px;
        }
    }
    @media (min-width: 1200px) {
        .container, .container-lg, .container-md, .container-sm, .container-xl {
            max-width: 1140px;
        }
    }
    @media (min-width: 1400px) {
        .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
            max-width: 1320px;
        }
    } 
    @media (max-width: 475px) {
        .explore-property-section__content {
            margin-bottom: 50px;
        }
        .h-14 {
            height: 2.5rem;
        }
        .w-14 {
            width: 2.5rem;
        }
    }

</style>