<?php

use common\models\Hotel;
use common\models\Tour;
use common\models\FooterContent;
use common\models\tour\TourCoreCity;
use common\helpers\DateHelper;
use kartik\select2\Select2;

/* @var $modelSocial FooterContent */
/* @var $modelToursWithSlider Tour */
/* @var $modelCitiesTitleFrom TourCoreCity */
/* @var $modelCitiesTitleTo TourCoreCity */

$sliderHotelItems = Hotel::find()->where(['is', 'is_deleted', new \yii\db\Expression('null')])->all();
?>

<div class="recommended__container">
    <div class="features-block">
        <div class="features-block__first-column">
            <div class="features-block__first-column-icon">
                <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="53" height="53" rx="21" fill="#ECECEC"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M22.9883 13.6667C22.7582 13.8733 22.5172 14.0675 22.2665 14.2486C21.8319 14.5402 21.3433 14.7415 20.83 14.8436C20.6069 14.8873 20.3735 14.9063 19.9083 14.9427C18.7402 15.0361 18.1554 15.0827 17.6683 15.2548C17.1112 15.4512 16.6053 15.7699 16.1876 16.1876C15.7699 16.6053 15.4512 17.1112 15.2548 17.6683C15.0827 18.1554 15.036 18.7402 14.9427 19.9083C14.926 20.2171 14.8929 20.5248 14.8435 20.83C14.7415 21.3433 14.5402 21.8319 14.2485 22.2665C14.1217 22.4561 13.97 22.634 13.6667 22.9883C12.9069 23.8808 12.5263 24.3271 12.3031 24.7938C11.7883 25.8729 11.7883 27.1271 12.3031 28.2063C12.5263 28.6729 12.9069 29.1192 13.6667 30.0117C13.97 30.3661 14.1217 30.544 14.2485 30.7336C14.5402 31.1681 14.7415 31.6567 14.8435 32.17C14.8873 32.3931 14.9063 32.6265 14.9427 33.0917C15.036 34.2598 15.0827 34.8446 15.2548 35.3317C15.4512 35.8888 15.7699 36.3948 16.1876 36.8124C16.6053 37.2301 17.1112 37.5489 17.6683 37.7452C18.1554 37.9173 18.7402 37.964 19.9083 38.0573C20.3735 38.0938 20.6069 38.1127 20.83 38.1565C21.3433 38.2586 21.8319 38.4613 22.2665 38.7515C22.456 38.8783 22.634 39.03 22.9883 39.3333C23.8808 40.0931 24.3271 40.4738 24.7938 40.6969C25.8729 41.2117 27.1271 41.2117 28.2063 40.6969C28.6729 40.4738 29.1192 40.0931 30.0117 39.3333C30.366 39.03 30.544 38.8783 30.7335 38.7515C31.1681 38.4598 31.6567 38.2586 32.17 38.1565C32.3931 38.1127 32.6265 38.0938 33.0917 38.0573C34.2598 37.964 34.8446 37.9173 35.3317 37.7452C35.8888 37.5489 36.3948 37.2301 36.8124 36.8124C37.2301 36.3948 37.5489 35.8888 37.7452 35.3317C37.9173 34.8446 37.964 34.2598 38.0573 33.0917C38.0938 32.6265 38.1127 32.3931 38.1565 32.17C38.2585 31.6567 38.4613 31.1681 38.7515 30.7336C38.8783 30.544 39.03 30.3661 39.3333 30.0117C40.0931 29.1192 40.4738 28.6729 40.6969 28.2063C41.2117 27.1271 41.2117 25.8729 40.6969 24.7938C40.4738 24.3271 40.0931 23.8808 39.3333 22.9883C39.1268 22.7582 38.9325 22.5172 38.7515 22.2665C38.4596 21.832 38.2573 21.3436 38.1565 20.83C38.1071 20.5248 38.074 20.2171 38.0573 19.9083C37.964 18.7402 37.9173 18.1554 37.7452 17.6683C37.5489 17.1112 37.2301 16.6053 36.8124 16.1876C36.3948 15.7699 35.8888 15.4512 35.3317 15.2548C34.8446 15.0827 34.2598 15.0361 33.0917 14.9427C32.7829 14.926 32.4753 14.8929 32.17 14.8436C31.6564 14.7427 31.1681 14.5404 30.7335 14.2486C30.4828 14.0675 30.2418 13.8733 30.0117 13.6667C29.1192 12.9069 28.6729 12.5263 28.2063 12.3031C27.6736 12.0482 27.0905 11.9158 26.5 11.9158C25.9095 11.9158 25.3264 12.0482 24.7938 12.3031C24.3271 12.5263 23.8808 12.9069 22.9883 13.6667ZM32.0869 20.9146C32.309 21.1371 32.4337 21.4387 32.4337 21.7531C32.4337 22.0675 32.309 22.3691 32.0869 22.5917L22.5917 32.0883C22.4835 32.2068 22.3524 32.302 22.2064 32.3684C22.0604 32.4347 21.9024 32.4708 21.7421 32.4744C21.5817 32.478 21.4223 32.4491 21.2734 32.3894C21.1245 32.3297 20.9893 32.2404 20.8759 32.127C20.7625 32.0136 20.6732 31.8784 20.6135 31.7295C20.5538 31.5807 20.5249 31.4212 20.5285 31.2609C20.5321 31.1005 20.5682 30.9426 20.6346 30.7965C20.7009 30.6505 20.7962 30.5194 20.9146 30.4113L30.4083 20.916C30.6309 20.6939 30.9325 20.5692 31.2469 20.5692C31.5613 20.5692 31.8629 20.6939 32.0854 20.916M32.0373 30.4579C32.0373 30.8776 31.8706 31.28 31.5739 31.5768C31.2771 31.8735 30.8747 32.0402 30.455 32.0402C30.0354 32.0402 29.6329 31.8735 29.3362 31.5768C29.0394 31.28 28.8727 30.8776 28.8727 30.4579C28.8727 30.0383 29.0394 29.6358 29.3362 29.3391C29.6329 29.0423 30.0354 28.8756 30.455 28.8756C30.8747 28.8756 31.2771 29.0423 31.5739 29.3391C31.8706 29.6358 32.0373 30.0383 32.0373 30.4579ZM22.5435 24.1288C22.9632 24.1288 23.3657 23.9621 23.6624 23.6653C23.9591 23.3686 24.1258 22.9661 24.1258 22.5465C24.1258 22.1268 23.9591 21.7244 23.6624 21.4276C23.3657 21.1309 22.9632 20.9642 22.5435 20.9642C22.1239 20.9642 21.7214 21.1309 21.4247 21.4276C21.128 21.7244 20.9613 22.1268 20.9613 22.5465C20.9613 22.9661 21.128 23.3686 21.4247 23.6653C21.7214 23.9621 22.1239 24.1288 22.5435 24.1288Z" fill="var(--svg-color)"/>
                </svg>
            </div>
            <div class="features-block__first-column-info">
                <?php if (Yii::$app->request->getHostName() === 'umrahconnect.online') { ?>
                    <h4 class="features-block__first-column-info-title">
                        <?= Yii::t('app', 'Авиабилеты') ?>
                    </h4>
                    <p class="features-block__first-column-info-desc">
                        <?= Yii::t('app', 'Гарантированные авиабилеты и места в самолёте') ?>
                    </p>
                <?php } else { ?>
                    <h4 class="features-block__first-column-info-title">
                        <?= Yii::t('app', 'Даем бонусы клиентам') ?>
                    </h4>
                    <p class="features-block__first-column-info-desc">
                        <?= Yii::t('app', 'Разные уровни начислений и хороший размер бонусов') ?>
                    </p>
                <?php } ?>
            </div>
        </div>
        <div class="features-block__second-column">
            <div class="features-block__second-column-icon">
                <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="53" height="53" rx="21" fill="#ECECEC"/>
                    <g clip-path="url(#clip0_1_93)">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M38.3071 14.4091L40.5277 15.1631C40.6832 15.2256 40.8134 15.3381 40.8978 15.4829C40.9822 15.6277 41.016 15.7965 40.9938 15.9626L38.9948 22.1106C38.8633 22.4797 38.5919 22.7822 38.2392 22.9527C37.8864 23.1233 37.4808 23.1482 37.1098 23.0221L31.4486 21.1785H31.0716L31.6475 23.9542C31.6695 24.093 31.6555 24.2352 31.607 24.3671C31.5584 24.499 31.4768 24.6163 31.37 24.7077C31.2633 24.7991 31.1348 24.8617 30.997 24.8893C30.8592 24.9169 30.7165 24.9088 30.5828 24.8656L27.9624 24.0205C27.8345 23.9795 27.7189 23.9073 27.6259 23.8103C27.533 23.7134 27.4656 23.5948 27.43 23.4653L26.3425 19.7368L25.7646 19.5358L19.9708 17.6716C19.7647 17.6191 19.5719 17.5237 19.4051 17.3916C19.2383 17.2595 19.1012 17.0937 19.0029 16.9051C18.9046 16.7164 18.8471 16.5091 18.8344 16.2968C18.8216 16.0844 18.8538 15.8717 18.9289 15.6726C19.2022 14.9055 19.6417 14.2082 20.2159 13.6308C20.7901 13.0533 21.4849 12.6098 22.2504 12.3321C23.016 12.0544 23.8335 11.9494 24.6444 12.0245C25.4553 12.0995 26.2396 12.3529 26.9412 12.7664L35.8214 17.2055L37.4413 14.697C37.534 14.5606 37.6689 14.4584 37.8253 14.406C37.9817 14.3536 38.1509 14.354 38.3071 14.407V14.4091ZM12.0207 29.2343C12.0208 27.2328 12.5334 25.2646 13.5095 23.5173C14.4856 21.77 15.8927 20.3016 17.597 19.2521C18.0677 19.6744 18.6289 19.9833 19.2375 20.1552L21.5555 20.9009C20.4087 21.2019 19.3364 21.7363 18.4056 22.4706C17.4748 23.205 16.7056 24.1235 16.146 25.1688C15.5865 26.214 15.2486 27.3635 15.1536 28.5452C15.0586 29.727 15.2085 30.9157 15.5939 32.0369H19.1257C19.8509 32.0369 20.5463 31.7488 21.0591 31.2361C21.5719 30.7233 21.86 30.0278 21.86 29.3026V27.0448C21.8477 26.6781 21.9094 26.3127 22.0414 25.9704C22.1733 25.6281 22.3727 25.3158 22.6279 25.0522C22.883 24.7885 23.1886 24.5789 23.5264 24.4358C23.8642 24.2928 24.2274 24.2191 24.5943 24.2193C24.7144 24.2193 24.8318 24.2124 24.9464 24.1986C25.1017 24.7337 25.3863 25.2223 25.775 25.6215C26.1636 26.0206 26.6445 26.3181 27.1753 26.4876L29.7811 27.3265H29.7853C30.2399 27.4739 30.7204 27.5241 31.1956 27.4738C31.6708 27.4235 32.1302 27.2739 32.5439 27.0346C32.9576 26.7953 33.3163 26.4718 33.5969 26.0849C33.8775 25.6981 34.0736 25.2565 34.1725 24.789L34.6552 24.9464C35.2848 26.5511 35.5528 28.2748 35.44 29.9949C35.3272 31.7149 34.8365 33.3889 34.0028 34.8976C33.1691 36.4063 32.0129 37.7126 30.6167 38.7234C29.2204 39.7342 27.6184 40.4246 25.9247 40.7454C24.2311 41.0662 22.4876 41.0096 20.8184 40.5796C19.1491 40.1495 17.5953 39.3566 16.2675 38.2574C14.9398 37.1581 13.8708 35.7796 13.1367 34.22C12.4027 32.6603 12.0216 30.958 12.0207 29.2343ZM24.4389 37.8224C25.7658 37.7151 27.0497 37.3019 28.1901 36.6151C29.3305 35.9283 30.2962 34.9866 31.0115 33.8639L30.8044 33.7127C30.0909 33.3446 29.3017 33.1475 28.4989 33.1368H25.4518C24.9194 33.1859 24.4165 33.4034 24.0162 33.7579C23.616 34.1124 23.3392 34.5854 23.2262 35.108C23.1133 35.6306 23.1699 36.1756 23.388 36.6638C23.6061 37.152 23.9743 37.5579 24.4389 37.8224Z" fill="var(--svg-color)"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_1_93">
                            <rect width="29" height="29" fill="white" transform="translate(12 12)"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
            <div class="features-block__second-column-info">
                <?php if (Yii::$app->request->getHostName() === 'jazeera.loc') { ?>
                    <h4 class="features-block__second-column-info-title">
                        <?= Yii::t('app', 'Отели Makkah & Medina') ?>
                    </h4>
                    <p class="features-block__second-column-info-desc">
                        <?= Yii::t('app', 'Мгновенное подтверждение отелей') ?>
                    </p>
                <?php } else { ?>
                    <h4 class="features-block__second-column-info-title">
                        <?= Yii::t('app', 'Расширенная география клиентов') ?>
                    </h4>
                    <p class="features-block__second-column-info-desc">
                        <?= Yii::t('app', 'Мы работаем на разных рынках в разных странах') ?>
                    </p>
                <?php } ?>
            </div>
        </div>
        <div class="features-block__third-column">
            <div class="features-block__third-column-icon">
                <svg width="53" height="53" viewBox="0 0 53 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="53" height="53" rx="21" fill="#ECECEC"/>
                    <path d="M19.5521 15.625C18.5106 15.625 17.5117 16.0387 16.7752 16.7752C16.0387 17.5117 15.625 18.5106 15.625 19.5521V31.0313C15.625 32.0728 16.0387 33.0716 16.7752 33.8081C17.5117 34.5446 18.5106 34.9583 19.5521 34.9583H31.0313C32.0728 34.9583 33.0716 34.5446 33.8081 33.8081C34.5446 33.0716 34.9583 32.0728 34.9583 31.0313V19.5521C34.9583 18.5106 34.5446 17.5117 33.8081 16.7752C33.0716 16.0387 32.0728 15.625 31.0313 15.625H19.5521ZM23.1662 37.9792C22.5062 37.9795 21.8568 37.8135 21.2779 37.4965C20.699 37.1795 20.2093 36.7217 19.8542 36.1655H31.6306C32.2262 36.1656 32.816 36.0484 33.3664 35.8206C33.9167 35.5928 34.4168 35.2588 34.838 34.8377C35.2592 34.4165 35.5934 33.9166 35.8214 33.3663C36.0493 32.816 36.1667 32.2262 36.1667 31.6306V19.8542C36.7227 20.2095 37.1803 20.6992 37.4971 21.2781C37.8138 21.857 37.9797 22.5063 37.9792 23.1662V31.6306C37.9792 32.4643 37.815 33.2898 37.4959 34.0601C37.1769 34.8303 36.7092 35.5302 36.1197 36.1197C35.5302 36.7092 34.8303 37.1769 34.0601 37.4959C33.2898 37.815 32.4643 37.9792 31.6306 37.9792H23.1662Z" fill="var(--svg-color)"/>
                </svg>
            </div>
            <div class="features-block__third-column-info">
                <?php if (Yii::$app->request->getHostName() === 'jazeera.loc') { ?>
                    <h4 class="features-block__third-column-info-title">
                        <?= Yii::t('app', 'Виза онлайн') ?>
                    </h4>
                    <p class="features-block__third-column-info-desc">
                        <?= Yii::t('app', 'e-Umrah Visa за 24 часа, статусы в реальном времени') ?>
                    </p>
                <?php } else { ?>
                    <h4 class="features-block__third-column-info-title">
                        <?= Yii::t('app', 'Постоянная забота') ?>
                    </h4>
                    <p class="features-block__third-column-info-desc">
                        <?= Yii::t('app', '24/7 Мы всегда на связи и рады помочь нашим клиентам по любым вопросам') ?>
                    </p>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="price-calendar-block">
        <h2 class="price-calendar-block__title"><?= Yii::t('app', 'Календарь низких цен') ?></h2>
        <label for="cities-from" style="color: #000;"><?= Yii::t('app', 'Город вылета') ?> </label>
        <select name="cities-from" class="tour-form__cities-from">
            <?php foreach ($modelCitiesTitleFrom as $key => $cityFrom) { ?>
                <option value="<?= $key; ?>"><?= $cityFrom; ?></option>
            <?php } ?>
        </select>

        <input type="hidden" id="calendarInputCityFromId" name="calendarCityFromId">

        <ul class="tour-list__cities-to"></ul>

        <div class="price-calendar-block__chart" style="height: 150px; display: none;">
            <canvas id="calendarChart"></canvas>
        </div>
    </div>

    <div class="recommended-tours">
        <h2 class="recommended-tours__title"><?= Yii::t('app', 'Рекомендуемые туры для Вас') ?></h2>
        <div class="recommended-tours__slider owl-carousel">
            <?php foreach($modelToursWithSlider as $sliderTourItem) { ?>
                <a href="/tour/view/?id=<?= $sliderTourItem->id; ?>" class="recommended-tours__slider-item" target="_blank">
                    <span class="recommended-tours__slider-item-date"><?= date('d.m.Y', strtotime($sliderTourItem->start_date)); ?></span>
                    <img data-src="<?= $sliderTourItem->tourCore->getImgLink() ?>" class="recommended-tours__slider-item-tour-img owl-lazy" alt="tour-photo">
                    <div class="recommended-tours__slider-item-info">
                        <h3 class="recommended-tours__slider-item-title"><?= $sliderTourItem->tourCore->title; ?></h3>
                        <div class="recommended-tours__slider-item-nights"><?= $sliderTourItem->tourCore->number_of_nights . ' ' . DateHelper::pluralization($sliderTourItem->tourCore->number_of_nights); ?></div>
                        <div class="recommended-tours__slider-item-desc"><?= $sliderTourItem->tourCore->desc_with_main_page; ?></div>
                    </div>
                </a>
            <?php } ?>
        </div>
    </div>

    <div class="about-us-block">
        <h2 class="about-us-block__title"><?= Yii::t('app', 'О нас') ?></h2>
        <p class="about-us-block__desc">
            <?= Yii::t('app', 'О нас home page desc') ?>
        </p>
        <div class="about-us-block__columns">
            <div class="about-us-block__first-column">
                <svg width="41" height="38" viewBox="0 0 41 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="41" height="38" rx="13" fill="#ECECEC"/>
                    <path d="M20.8541 10.5001C20.769 10.3483 20.645 10.222 20.4949 10.134C20.3448 10.0461 20.174 9.99976 20.0001 9.99976C19.8261 9.99976 19.6553 10.0461 19.5052 10.134C19.3551 10.222 19.2311 10.3483 19.1461 10.5001C18.9461 10.8641 18.7537 11.2328 18.5691 11.6061C17.9872 12.787 17.4926 14.009 17.0891 15.2621C16.9501 15.6931 16.5381 15.9921 16.0661 16.0051C14.6353 16.0427 13.2091 16.1847 11.7991 16.4301C11.0251 16.5661 10.7341 17.4481 11.2841 17.9861C11.4094 18.1094 11.5361 18.2311 11.6641 18.3511C12.6211 19.2549 13.633 20.0989 14.6941 20.8781C15.0611 21.1471 15.2121 21.6081 15.0721 22.0301C14.5387 23.6331 14.1571 25.2827 13.9321 26.9571C13.8321 27.7121 14.6401 28.2451 15.3421 27.8851C16.7341 27.1713 18.0652 26.3445 19.3221 25.4131C19.5189 25.2694 19.7563 25.192 20.0001 25.192C20.2438 25.192 20.4812 25.2694 20.6781 25.4131C21.9346 26.3449 23.2658 27.1717 24.6581 27.8851C25.3591 28.2451 26.1681 27.7121 26.0681 26.9571C26.0294 26.6738 25.9871 26.3921 25.9411 26.1121C25.71 24.7271 25.3713 23.3623 24.9281 22.0301C24.7881 21.6081 24.9381 21.1471 25.3061 20.8781C26.5098 19.9961 27.6493 19.0296 28.7161 17.9861C29.2661 17.4481 28.9761 16.5661 28.2011 16.4301C26.7912 16.1833 25.3649 16.0413 23.9341 16.0051C23.7078 16.0015 23.4882 15.9282 23.3051 15.7952C23.1221 15.6623 22.9845 15.4761 22.9111 15.2621C22.3798 13.6128 21.6909 12.0174 20.8541 10.5001Z" stroke="#404040" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3 class="about-us-block__first-column-title"><?= Yii::t('app', 'Даем бонусы клиентам') ?></h3>
                <p class="about-us-block__first-column-desc">
                    <?= Yii::t('app', 'Разные уровни начислений и хороший размер бонусов') ?>
                </p>
            </div>
            <div class="about-us-block__second-column">
                <svg width="41" height="38" viewBox="0 0 41 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="41" height="38" rx="13" fill="#ECECEC"/>
                    <path d="M29.75 25.5042V23.8791C29.7464 21.4356 28.8263 19.0824 27.1714 17.2846C25.5165 15.4868 23.2474 14.3753 20.8125 14.1698V12.5042H23.25V10.8792H16.75V12.5042H19.1875V14.1698C16.7526 14.3753 14.4835 15.4868 12.8286 17.2846C11.1737 19.0824 10.2536 21.4356 10.25 23.8791V25.5042H8.625V27.1292H31.375V25.5042H29.75ZM20 15.7542C21.872 15.7572 23.6857 16.4053 25.1357 17.5892C26.5858 18.7731 27.5835 20.4206 27.9609 22.2541H12.0391C12.4165 20.4206 13.4142 18.7731 14.8643 17.5892C16.3143 16.4053 18.128 15.7572 20 15.7542ZM11.875 23.8791H28.125V25.5042H11.875V23.8791Z" fill="#404040"/>
                </svg>
                <h3 class="about-us-block__second-column-title"><?= Yii::t('app', 'Расширенная география') ?></h3>
                <p class="about-us-block__second-column-desc">
                    <?= Yii::t('app', 'Мы работаем на разных рынках в разных странах') ?>
                </p>
            </div>
            <div class="about-us-block__third-column">
                <svg width="41" height="38" viewBox="0 0 41 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="41" height="38" rx="13" fill="#ECECEC"/>
                    <path d="M20 24C19.4696 24 18.9609 23.7893 18.5858 23.4142C18.2107 23.0391 18 22.5304 18 22C18 20.89 18.89 20 20 20C20.5304 20 21.0391 20.2107 21.4142 20.5858C21.7893 20.9609 22 21.4696 22 22C22 22.5304 21.7893 23.0391 21.4142 23.4142C21.0391 23.7893 20.5304 24 20 24ZM26 27V17H14V27H26ZM26 15C26.5304 15 27.0391 15.2107 27.4142 15.5858C27.7893 15.9609 28 16.4696 28 17V27C28 27.5304 27.7893 28.0391 27.4142 28.4142C27.0391 28.7893 26.5304 29 26 29H14C13.4696 29 12.9609 28.7893 12.5858 28.4142C12.2107 28.0391 12 27.5304 12 27V17C12 15.89 12.89 15 14 15H15V13C15 11.6739 15.5268 10.4021 16.4645 9.46447C17.4021 8.52678 18.6739 8 20 8C20.6566 8 21.3068 8.12933 21.9134 8.3806C22.52 8.63188 23.0712 9.00017 23.5355 9.46447C23.9998 9.92876 24.3681 10.48 24.6194 11.0866C24.8707 11.6932 25 12.3434 25 13V15H26ZM20 10C19.2044 10 18.4413 10.3161 17.8787 10.8787C17.3161 11.4413 17 12.2044 17 13V15H23V13C23 12.2044 22.6839 11.4413 22.1213 10.8787C21.5587 10.3161 20.7956 10 20 10Z" fill="#404040"/>
                </svg>
                <h3 class="about-us-block__third-column-title"><?= Yii::t('app', 'Постоянная забота') ?></h3>
                <p class="about-us-block__third-column-desc">
                    <?= Yii::t('app', '24/7 Мы всегда на связи и рады помочь нашим клиентам по любым вопросам') ?>
                </p>
            </div>
        </div>
    </div>

    <div class="recommended-hotels" style="display: none;">
        <div class="recommended-hotels__slider-columns">
            <div class="recommended-hotels__slider-first-column">
                <div class="reccomended-hotels__slider-first owl-carousel">
                    <?php
                        foreach ($sliderHotelItems as $index => $sliderHotelItem) {
                    ?>
                        <div class="reccomended-hotels__slider-first-item">
                            <a class="reccomended-hotels__slider-first-item-link" href="/hotels/<?= $sliderHotelItem->slug; ?>/" target="_blank">
                                <img data-src="<?= $sliderHotelItem->getMainImage() ?>" class="reccomended-hotels__slider-first-item-main-img owl-lazy" alt="photo">
                                <div class="reccomended-hotels__slider-first-item-info">
                                    <div class="reccomended-hotels__slider-first-item-info-rate-block">
                                        <div class="reccomended-hotels__slider-first-item-info-rate-number"><?= $sliderHotelItem->rate; ?></div>
                                        <img src="/img/icon/icon-star.svg" class="reccomended-hotels__slider-first-item-info-rate-star" alt="star">
                                    </div>
                                    <h3 class="reccomended-hotels__slider-first-item-title"><?= $sliderHotelItem->title; ?></h3>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="recommended-hotels__slider-second-column">
                <h2 class="recommended-hotels__title"><?= Yii::t('app', 'Рекомендуемые отели') ?></h2>
                <p class="recommended-hotels__desc"><?= Yii::t('app', 'Рекомендуемые отели home page desc') ?></p>
                <div class="reccomended-hotels__slider-second owl-carousel">
                    <?php
                        foreach ($sliderHotelItems as $index => $sliderHotelItem) {
                    ?>
                        <div class="reccomended-hotels__slider-second-item">
                            <a class="reccomended-hotels__slider-second-item-link" href="/hotels/<?= $sliderHotelItem->slug; ?>/" target="_blank">
                                <img data-src="<?= $sliderHotelItem->getMainImage() ?>" class="reccomended-hotels__slider-second-item-main-img owl-lazy" alt="photo">
                                <div class="reccomended-hotels__slider-second-item-info">
                                    <div class="reccomended-hotels__slider-second-item-info-rate-block">
                                        <div class="reccomended-hotels__slider-second-item-info-rate-number"><?= $sliderHotelItem->rate; ?></div>
                                        <img src="/img/icon/icon-star.svg" class="reccomended-hotels__slider-second-item-info-rate-star" alt="star">
                                    </div>
                                    <h3 class="reccomended-hotels__slider-second-item-title"><?= $sliderHotelItem->title; ?></h3>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="recommended-transfers" style="display: none;">
        <h2 class="recommended-transfers__title"><?= Yii::t('app', 'Трансферы') ?></h2>
        <div class="recommended-transfers__slider owl-carousel">
            <?php foreach($modelTransferWithSlider as $sliderTransferItem) { ?>
                <a href="#" class="recommended-transfers__slider-item">
                    <span class="recommended-transfers__slider-item-price"><?= '$' . intval($sliderTransferItem->price); ?></span>
                    <img data-src="<?= $sliderTransferItem->getImgLink() ?>" class="recommended-transfers__slider-item-transfer-img owl-lazy" alt="transfer-photo">
                    <div class="recommended-transfers__slider-item-info">
                        <h3 class="recommended-transfers__slider-item-title"><?= $sliderTransferItem->title; ?></h3>
                    </div>
                </a>
            <?php } ?>
        </div>
    </div>

    <div class="recommended-visa" style="display: none;">
        <h2 class="recommended-visa__title"><?= Yii::t('app', 'Визы') ?></h2>
        <div class="recommended-visa__slider owl-carousel">
            <?php foreach($modelVisaWithSlider as $sliderVisaItem) { ?>
                <a href="#" class="recommended-visa__slider-item">
                    <span class="recommended-visa__slider-item-price"><?= '$' . intval($sliderVisaItem->price); ?></span>
                    <img data-src="<?= $sliderVisaItem->getImgLink() ?>" class="recommended-visa__slider-item-visa-img owl-lazy" alt="visa-photo">
                    <div class="recommended-visa__slider-item-info">
                        <h3 class="recommended-visa__slider-item-title"><?= $sliderVisaItem->title; ?></h3>
                        <div class="recommended-visa__slider-item-desc"><?= $sliderVisaItem->visa_order_desc; ?></div>
                    </div>
                </a>
            <?php } ?>
        </div>
    </div>

    <div class="social-buttons-block">
        <h2 class="social-buttons-block__title"><?= Yii::t('app', 'Давайте быть на связи') ?></h2>
        <div class="social-buttons-block__wrapper">
            <a href="<?= $modelSocial->footer_telegram; ?>" class="social-button__telegram">
                <span class="social-button__telegram-icon"><img src="/img/social-icons/telegram-icon.svg" alt="telegram-icon"></span>
                Telegram
            </a>
            <a href="<?= $modelSocial->footer_facebook; ?>" class="social-button__facebook">
                <span class="social-button__facebook-icon"><img src="/img/social-icons/facebook-icon.svg" alt="facebook-icon"></span>
                Facebook
            </a>
            <a href="<?= $modelSocial->footer_youtube; ?>" class="social-button__youtube">
                <span class="social-button__youtube-icon"><img src="/img/social-icons/youtube-icon.svg" alt="youtube-icon"></span>
                Youtube
            </a>
            <a href="<?= $modelSocial->footer_instagram; ?>" class="social-button__instagram">
                <span class="social-button__instagram-icon"><img src="/img/social-icons/instagram-icon.svg" alt="instagram-icon"></span>
                Instagram
            </a>
        </div>
    </div>
</div>