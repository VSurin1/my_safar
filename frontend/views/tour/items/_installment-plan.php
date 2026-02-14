<?php

use common\models\Tour;
use frontend\models\form\TourForm;
use common\models\modules\ModuleSettings;

/* @var $moduleStateInstallment string */
/* @var $modelTour Tour */
/* @var $modelTourForm TourForm */
/* @var $valuesWithKeysForModule ModuleSettings */
?>

<?php if ($modelTour->tourCore->tourCoreCountryFrom[0]->country_id == 6 && $moduleStateInstallment == 1) { ?>
    <div class="installment-body">
        <div class="installment-plan">
            <span class="installment-plan-name" style="width: 100%; font-size: 11px; margin-right: 2px;">
                <?= Yii::t('app', 'В рассрочку') ?>:
            </span>
            <span class="installment-plan-content" style=" display: flex; align-items: center; ">
                <span style=" margin-right: 4px; display: flex; gap: 2px; font-size: 10px;">
                    <span class="installmentMain"></span>
                    <span style=" font-weight: 800; "> COM</span></span>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" width="50px" height="50px" style=" width: 12px; height: 12px; margin-top: 1px; ">
                        <path d="M 25 2 C 12.309295 2 2 12.309295 2 25 C 2 37.690705 12.309295 48 25 48 C 37.690705 48 48 37.690705 48 25 C 48 12.309295 37.690705 2 25 2 z M 25 4 C 36.609824 4 46 13.390176 46 25 C 46 36.609824 36.609824 46 25 46 C 13.390176 46 4 36.609824 4 25 C 4 13.390176 13.390176 4 25 4 z M 25 11 A 3 3 0 0 0 22 14 A 3 3 0 0 0 25 17 A 3 3 0 0 0 28 14 A 3 3 0 0 0 25 11 z M 21 21 L 21 23 L 22 23 L 23 23 L 23 36 L 22 36 L 21 36 L 21 38 L 22 38 L 23 38 L 27 38 L 28 38 L 29 38 L 29 36 L 28 36 L 27 36 L 27 21 L 26 21 L 22 21 L 21 21 z" style=" fill: #000;"></path>
                    </svg>
                </span>
            </span>
        </div>

        <div class="search__fullinfo viewMoreInformation containerInstallmentTour">
            <span style="position: absolute;right: 0;top: 7px;text-align: left;font-size: 11px;font-weight: 500;line-height: 1;font-style: italic;color: #ff0017;margin-bottom: 1.3px;display: block;width: 190px;">
                <?= Yii::t('app', 'Только для граждан <strong>Кыргызстана</strong>') ?>
            </span>
            <span style="text-align: left; font-size: 14px; font-weight: 600; color: #000; margin-bottom: 1.3px; ">
                <?= Yii::t('app', 'Ваша рассрочка') ?>:
            </span>
            <ul>
                <li style="margin-bottom: 3px; font-size: 11px;">
                    <?= Yii::t('app', ' На {firstPeriodFinancing} месяца = <span class="installmentThreeMonths"></span> COM/месяц', ['firstPeriodFinancing' => $valuesWithKeysForModule['first_financing_period']]) ?>
                </li>
                <li style="text-align: left; margin-bottom: 3px; font-size: 11px;">
                    <?= Yii::t('app', ' На {secondPeriodFinancing} месяцев = <span class="installmentSixMonths"></span> COM/месяц', ['secondPeriodFinancing' => $valuesWithKeysForModule['second_financing_period']]) ?>
                </li>
                <li style="text-align: left; font-size: 11px;">
                    <?= Yii::t('app', ' На {thirdPeriodFinancing} месяцев = <span class="installmentNineMonths"></span> COM/месяц', ['thirdPeriodFinancing' => $valuesWithKeysForModule['third_financing_period']]) ?>
                </li>
                <li style="text-align: left; ">
                    <a href="/installment/order/?tourName=<?= $modelTour->tourCore->title ?>&tourPrice=<?= $modelTourForm->getPriceFormat($modelTour) ?>" class="linkInstallment" style=" text-align: left; color: var(--red-color); font-size: 11px; margin-top: 2px; display: block; font-weight: 500;" target="_blank">
                        <?= Yii::t('app', 'Узнать подробнее') ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
<?php } ?>