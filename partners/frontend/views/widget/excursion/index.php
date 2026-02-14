<?php

use partners\frontend\assets\widget\CommonAssets;
use partners\frontend\assets\widget\pages\excursion\IndexAssets;
use yii\web\View;

/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $this View */

CommonAssets::register($this);
IndexAssets::register($this);
?>
<div class="section-space--sm bg-primary-5p widget-index-page">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-4 order-2 order-lg-1">
                <div class="py-6 px-8 bg-neutral-0 rounded-4 box-shadow">
                    <h4 class="mb-0"> Фильтр экскурсий </h4>
                    <div class="hr-dashed my-6 opacity-50"></div>
                    <div class="d-flex align-items-center justify-content-between rounded-pill border border-neutral-40 bg-primary-3p px-5 py-2">
                        <input type="text" class="inputExcursionSearch form-control bg-transparent border-0 focus-outline-0" placeholder="Введите город">
                        <button type="button" class="border-0 bg-transparent p-0 lh-1">
                            <span class="btnExcursionSearch material-symbols-outlined mat-icon clr-neutral-600"> search </span>
                        </button>
                    </div>
                    <div class="form-field-search-result">
                        <!-- Ajax -->
                    </div>
                    <div class="hr-dashed my-6 opacity-50"></div>
                </div>
            </div>
            <div class="col-lg-8 order-1 order-lg-2">
                <div class="row">
                    <div class="col-12">
                        <div class="bg-neutral-0 rounded-2 py-3 px-6 box-shadow">
                            <ul class="list list-row align-items-center flex-wrap gap-3">
                                <li class="d-none d-xl-block">
                                    <p class="mb-0 clr-neutral-500"> Показано <?= count($dataProvider->getModels()) ?> из <?= $dataProvider->getTotalCount() ?> Результатов </p>
                                </li>
                                <li class="d-none d-lg-flex align-items-center" style='margin-left: auto;'>
                                    <p class="mb-0 clr-neutral-500 flex-grow-1"> Сортировать по: </p>
                                    <select class="selectExcursionSort form-select py-0 border-0 w-auto">
                                        <option value="new" <?= Yii::$app->request->get('sort') !== 'date' ? '' : 'selected' ?> >Новым</option>
                                        <option value="date" <?= Yii::$app->request->get('sort') === 'date' ? 'selected' : '' ?>  >Дате</option>
                                    </select>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="widget-page-index-content">
                        <?= $this->render('_list_post', ['dataProvider' => $dataProvider]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>