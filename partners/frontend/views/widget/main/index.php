<?php

use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\main\IndexAssets;
use frontend\models\form\TourForm;
use yii\web\View;

/* @var $this View */
/* @var $site String */
/* @var $model TourForm */

CommonAssets::register($this);
IndexAssets::register($this);
?>

<div class="full-search">
    <div class="full-search__container">
        <div class="full-search__body">
            <div class="full-search__tabs">
                <div data-tabs class="tabs-main">
                    <div class="tabs-main__nav _icon-spoiler">
                        <nav data-tabs-titles class="tabs-main__navigation">
                            <button type="button" class="tabs-main__title _tab-active _icon-flight">Туры</button>
                        </nav>
                    </div>
                    <div class="tabs-main__items">
                        <!-- === -->
                        <div class="tabs-main__header _search-settings">
                            <div class="tabs-main__flight flight-tour">
                                <label class="flight-tour__true">
                                    <input data-search-input class="inp-hidden btn_flight-tour" type="radio" name="Flight" checked value="true">
                                    <span>С перелетом</span>
                                </label>
                                <label class="flight-tour__false">
                                    <input data-search-input class="inp-hidden value-false  btn_flight-tour" type="radio" name="Flight" value="false">
                                    <span>Без перелета</span>
                                </label>
                            </div>
                        </div>
                        <!-- === -->
                        <div class="tabs-main__box">
                            <div data-tabs-body class="tabs-main__content">
                                <!-- ? form-tour ======================================================================================================================================================== -->
                                <div data-search-tab class="tabs-main__body">
                                    <?= $this->render('form-tour', ['model' => $model, 'site' => $site]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>