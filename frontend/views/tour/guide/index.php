<?php

$this->registerCssFile('@web/css/guide/remixicon.css');
$this->registerCssFile('@web/css/guide/plugin.css');
$this->registerCssFile('@web/css/guide/main-style.css');

$this->registerJsFile('@web/js/guide/plugin.js');
$this->registerJsFile('@web/js/guide/main.js');
$this->registerJsFile('@web/js/guide/popper.min.js');
?>

<div class="tour-guid" style="margin-top: 110px;">
    <section class="tour-details-section section-padding2" style="padding-top: 0;">
        <div class="tour-details-area">
            <div class="tour-details-banner">
                <div class="swiper tourSwiper-active">
                    <div class="swiper-wrapper">
                        <?php foreach ($guide->getGalleryUrls() as $galleryImgUrl) { ?>
                            <div class="swiper-slide">
                                <img src="<?= $galleryImgUrl ?>" alt="tour" style="height: 400px; object-fit: cover;">
                            </div>
                        <?php } ?>
                    </div>
                    <div class="swiper-button-next">
                        <svg xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="0 0 24 24" fill="none">
                            <path d="M9.71069 18.2929C10.1012 18.6834 10.7344 18.6834 11.1249 18.2929L16.0123 13.4006C16.7927 12.6195 16.7924 11.3537 16.0117 10.5729L11.1213 5.68254C10.7308 5.29202 10.0976 5.29202 9.70708 5.68254C9.31655 6.07307 9.31655 6.70623 9.70708 7.09676L13.8927 11.2824C14.2833 11.6729 14.2833 12.3061 13.8927 12.6966L9.71069 16.8787C9.32016 17.2692 9.32016 17.9023 9.71069 18.2929Z" fill="#0F0F0F"></path>
                        </svg>
                    </div>
                    <div class="swiper-button-prev">
                        <svg xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="0 0 24 24" fill="none">
                            <path d="M14.2893 5.70708C13.8988 5.31655 13.2657 5.31655 12.8751 5.70708L7.98768 10.5993C7.20729 11.3805 7.2076 12.6463 7.98837 13.427L12.8787 18.3174C13.2693 18.7079 13.9024 18.7079 14.293 18.3174C14.6835 17.9269 14.6835 17.2937 14.293 16.9032L10.1073 12.7175C9.71678 12.327 9.71678 11.6939 10.1073 11.3033L14.2893 7.12129C14.6799 6.73077 14.6799 6.0976 14.2893 5.70708Z" fill="#0F0F0F"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="tour-details-container">
                <div class="container">
                    <div class="details-heading">
                        <div class="d-flex flex-column">
                            <h4 class="title"><?= $guide->leader_group ?></h4>
                        </div>
                    </div>
                    <div class="mt-30">
                        <div class="row g-4">
                            <div class="col-xl-8 col-lg-7">
                                <div class="tour-details-content">
                                    <h4 class="title"><?= Yii::t('app', 'О гиде') ?></h4>
                                    <p class="pera">
                                        <?= $guide->leader_group_desc ?>
                                    </p>
                                </div>
                                <div class="tour-include-exclude radius-6">
                                    <div class="includ-exclude-point">
                                        <h4 class="title"><?= Yii::t('app', 'Показатели') ?>:</h4>
                                        <ul class="expect-list">
                                            <?php if (!empty($guide->leader_group_rating)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🏆</span> <?= Yii::t('app', 'Рейтинг') ?>: <?= $guide->leader_group_rating ?>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->position)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">👨🏼‍💻</span> <?= Yii::t('app', 'Должность') ?>: <?= $guide->position ?>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->languages)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🌍</span> <?= Yii::t('app', 'Языки') ?>: <?= $guide->languages ?>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->number_of_trips)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">✈️</span> <?= Yii::t('app', 'Опыт') ?>: <?= $guide->number_of_trips ?> <?= Yii::t('app', 'поездок') ?>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->leader_group_work_experience)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">✈️</span> <?= Yii::t('app', 'Стаж') ?>: <?= $guide->leader_group_work_experience ?>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->social_facebook_link)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🔹</span> <?= Yii::t('app', 'Фейсбук') ?>: <a href="<?= $guide->social_facebook_link ?>"><?= $guide->social_facebook_link ?></a>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->social_instagram_link)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🔹</span> <?= Yii::t('app', 'Инстаграм') ?>: <a href="<?= $guide->social_instagram_link ?>"><?= $guide->social_instagram_link ?></a>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->social_x_link)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🔹</span> <?= Yii::t('app', 'X(Twitter)') ?>: <a href="<?= $guide->social_x_link ?>"><?= $guide->social_x_link ?></a>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->social_linkedin_link)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🔹</span> <?= Yii::t('app', 'Linkedin') ?>: <a href="<?= $guide->social_linkedin_link ?>"><?= $guide->social_linkedin_link ?></a>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->social_dribbble_link)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🔹</span> <?= Yii::t('app', 'TikTok') ?>: <a href="<?= $guide->social_dribbble_link ?>"><?= $guide->social_dribbble_link ?></a>
                                                </li>
                                            <?php } ?>

                                            <?php if (!empty($guide->social_website_link)) { ?>
                                                <li class="list">
                                                    <span style="margin-right: 10px;">🔹</span> <?= Yii::t('app', 'Website') ?>: <a href="<?= $guide->social_website_link ?>"><?= $guide->social_website_link ?></a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-5">
                                <div class="date-travel-card position-sticky top-0">
                                    <?php if (!empty($guide->getLeaderGroupPhoto())) { ?>
                                        <div class="user-profile">
                                            <?php if (!empty($guide->status) && $guide->status != 0) { ?>
                                                <div class="tour-guide-label-status"></div>
                                            <?php } ?>

                                            <?php if (!empty($guide->verified)) { ?>
                                                <div class="tour-guide-label-verified"></div>
                                            <?php } ?>

                                            <img src="<?= $guide->getLeaderGroupPhoto() ?> " alt="user">
                                        </div>
                                    <?php } ?>

                                    <div class="footer bg-transparent">
                                        <?php if (!empty($guide->guide_phone)) { ?>
                                            <h4 class="title"><span style="margin-right: 5px;">📞</span> <?= $guide->guide_phone ?></h4>
                                        <?php } ?>

                                        <?php if (!empty($guide->email)) { ?>
                                            <h4 class="title"><span style="margin-right: 5px;">✉️</span> <?= $guide->email ?></h4>
                                        <?php } ?>

                                        <?php if (!empty($guide->social_telegram_link)) { ?>
                                            <h4 class="title">
                                                <span style="margin-right: 5px;">
                                                    <svg width="20px" height="20px" viewBox="0 0 256 256" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid"><g><path d="M128,0 C57.307,0 0,57.307 0,128 L0,128 C0,198.693 57.307,256 128,256 L128,256 C198.693,256 256,198.693 256,128 L256,128 C256,57.307 198.693,0 128,0 L128,0 Z" fill="#40B3E0"></path><path d="M190.2826,73.6308 L167.4206,188.8978 C167.4206,188.8978 164.2236,196.8918 155.4306,193.0548 L102.6726,152.6068 L83.4886,143.3348 L51.1946,132.4628 C51.1946,132.4628 46.2386,130.7048 45.7586,126.8678 C45.2796,123.0308 51.3546,120.9528 51.3546,120.9528 L179.7306,70.5928 C179.7306,70.5928 190.2826,65.9568 190.2826,73.6308" fill="#FFFFFF"></path><path d="M98.6178,187.6035 C98.6178,187.6035 97.0778,187.4595 95.1588,181.3835 C93.2408,175.3085 83.4888,143.3345 83.4888,143.3345 L161.0258,94.0945 C161.0258,94.0945 165.5028,91.3765 165.3428,94.0945 C165.3428,94.0945 166.1418,94.5735 163.7438,96.8115 C161.3458,99.0505 102.8328,151.6475 102.8328,151.6475" fill="#D2E5F1"></path><path d="M122.9015,168.1154 L102.0335,187.1414 C102.0335,187.1414 100.4025,188.3794 98.6175,187.6034 L102.6135,152.2624" fill="#B5CFE4"></path></g></svg>
                                                ️️</span> <?= $guide->social_telegram_link ?>
                                            </h4>
                                        <?php } ?>

                                        <?php if (!empty($guide->whatsapp)) { ?>
                                            <h4 class="title"><span style="margin-right: 5px;">
                                                <svg width="20px" height="20px" viewBox="-1.5 0 259 259" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid"><g><path d="M67.6631045,221.823373 L71.8484512,223.916047 C89.2873956,234.379413 108.819013,239.262318 128.350631,239.262318 L128.350631,239.262318 C189.735716,239.262318 239.959876,189.038158 239.959876,127.653073 C239.959876,98.3556467 228.101393,69.7557778 207.17466,48.8290445 C186.247927,27.9023111 158.345616,16.0438289 128.350631,16.0438289 C66.9655467,16.0438289 16.7413867,66.2679889 17.4389445,128.350631 C17.4389445,149.277365 23.7169645,169.50654 34.1803311,186.945485 L36.9705622,191.130831 L25.8096378,232.28674 L67.6631045,221.823373 Z" fill="#00E676"></path><path d="M219.033142,37.66812 C195.316178,13.2535978 162.530962,0 129.048189,0 C57.8972956,0 0.697557778,57.8972956 1.39511556,128.350631 C1.39511556,150.67248 7.67313556,172.296771 18.1365022,191.828389 L0,258.096378 L67.6631045,240.657433 C86.4971645,251.1208 107.423898,256.003705 128.350631,256.003705 L128.350631,256.003705 C198.803967,256.003705 256.003705,198.106409 256.003705,127.653073 C256.003705,93.4727423 242.750107,61.3850845 219.033142,37.66812 Z M129.048189,234.379413 L129.048189,234.379413 C110.214129,234.379413 91.380069,229.496509 75.3362401,219.7307 L71.1508934,217.638027 L30.6925422,228.101393 L41.1559089,188.3406 L38.3656778,184.155253 C7.67313556,134.628651 22.3218489,69.05822 72.5460089,38.3656778 C122.770169,7.67313556 187.643042,22.3218489 218.335585,72.5460089 C249.028127,122.770169 234.379413,187.643042 184.155253,218.335585 C168.111425,228.798951 148.579807,234.379413 129.048189,234.379413 Z M190.433273,156.9505 L182.760138,153.462711 C182.760138,153.462711 171.599213,148.579807 164.623636,145.092018 C163.926078,145.092018 163.22852,144.39446 162.530962,144.39446 C160.438289,144.39446 159.043173,145.092018 157.648058,145.789576 L157.648058,145.789576 C157.648058,145.789576 156.9505,146.487133 147.184691,157.648058 C146.487133,159.043173 145.092018,159.740731 143.696902,159.740731 L142.999345,159.740731 C142.301787,159.740731 140.906671,159.043173 140.209113,158.345616 L136.721325,156.9505 L136.721325,156.9505 C129.048189,153.462711 122.072611,149.277365 116.492149,143.696902 C115.097033,142.301787 113.00436,140.906671 111.609245,139.511556 C106.72634,134.628651 101.843436,129.048189 98.3556467,122.770169 L97.658089,121.375053 C96.9605312,120.677496 96.9605312,119.979938 96.2629734,118.584822 C96.2629734,117.189707 96.2629734,115.794591 96.9605312,115.097033 C96.9605312,115.097033 99.7507623,111.609245 101.843436,109.516571 C103.238551,108.121456 103.936109,106.028782 105.331225,104.633667 C106.72634,102.540993 107.423898,99.7507623 106.72634,97.658089 C106.028782,94.1703001 97.658089,75.3362401 95.5654156,71.1508934 C94.1703001,69.05822 92.7751845,68.3606623 90.6825112,67.6631045 L88.5898378,67.6631045 C87.1947223,67.6631045 85.1020489,67.6631045 83.0093756,67.6631045 C81.6142601,67.6631045 80.2191445,68.3606623 78.8240289,68.3606623 L78.1264712,69.05822 C76.7313556,69.7557778 75.3362401,71.1508934 73.9411245,71.8484512 C72.5460089,73.2435667 71.8484512,74.6386823 70.4533356,76.0337978 C65.5704312,82.3118178 62.7802,89.9849534 62.7802,97.658089 L62.7802,97.658089 C62.7802,103.238551 64.1753156,108.819013 66.2679889,113.701918 L66.9655467,115.794591 C73.2435667,129.048189 81.6142601,140.906671 92.7751845,151.370038 L95.5654156,154.160269 C97.658089,156.252942 99.7507623,157.648058 101.145878,159.740731 C115.794591,172.296771 132.535978,181.365022 151.370038,186.247927 C153.462711,186.945485 156.252942,186.945485 158.345616,187.643042 L158.345616,187.643042 C160.438289,187.643042 163.22852,187.643042 165.321193,187.643042 C168.808982,187.643042 172.994329,186.247927 175.78456,184.852811 C177.877233,183.457696 179.272349,183.457696 180.667465,182.06258 L182.06258,180.667465 C183.457696,179.272349 184.852811,178.574791 186.247927,177.179676 C187.643042,175.78456 189.038158,174.389445 189.735716,172.994329 C191.130831,170.204098 191.828389,166.716309 192.525947,163.22852 C192.525947,161.833405 192.525947,159.740731 192.525947,158.345616 C192.525947,158.345616 191.828389,157.648058 190.433273,156.9505 Z" fill="#FFFFFF"></path></g></svg>
                                                </span> <?= $guide->whatsapp ?>
                                            </h4>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>