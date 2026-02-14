<?php

use common\models\TourCore;
use managers\frontend\models\PaUserTransaction;

/* @var $model PaUserTransaction */
?>

<div class="row row-cols-1 row-cols-lg-2">
    <div class="col">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0">Заработано (за месяц)</p>
                        <h4 class="my-1"><?= Yii::$app->formatter->asCurrency($model->getAmountCurrentForMonth(), 'USD') ?></h4>
                        <p class="mb-0 font-13">
                            <i class='bx bxs-up-arrow align-middle'></i>
                            <?= Yii::$app->formatter->asCurrency($model->getAmountCurrentForDay(), 'USD') ?>
                            за сегодня
                        </p>
                    </div>
                    <div class="widgets-icons ms-auto">
                        <i class='bx bxs-wallet'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0">Продаж (за месяц)</p>
                        <h4 class="my-1"><?= $model->getCountSalesCurrentForMonth() ?> туров</h4>
                        <p class="mb-0 font-13">
                            <i class='bx bxs-up-arrow align-middle'></i>
                            <?= $model->getCountSalesCurrentForDay() ?>
                            за сегодня
                        </p>
                    </div>
                    <div class="widgets-icons ms-auto">
                        <i class='bx bxs-group'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end row-->
<div class="row row-cols-1 row-cols-xl-2">
    <div class="col-xl-12 d-flex">
        <div class="card radius-10 w-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h5 class="mb-1">
                            <i class='bx bxs-calendar'></i>
                            Статистика
                        </h5>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-3 mt-4">
                    <div class="col">
                        <div>
                            <p class="mb-0">Заработано (за год)</p>
                            <h4 class="my-1 text-white">
                                <?= Yii::$app->formatter->asCurrency($model->getAmountCurrentForYear(), 'USD') ?>
                            </h4>
                        </div>
                    </div>
                    <div class="col">
                        <div>
                            <p class="mb-0">Продажи (за год)</p>
                            <h4 class="my-1 text-white">
                                <?= $model->getCountSalesCurrentForYear() ?>
                            </h4>
                        </div>
                    </div>
                    <div class="col">
                        <div>
                            <p class="mb-0">Ожидают оплаты (за год)</p>
                            <h4 class="my-1 text-white">
                                <?= $model->getCountTourWaitPaymentCurrentForYear() ?>
                            </h4>
                        </div>
                    </div>
                </div>
                <div id="chart-statistic-years"></div>
            </div>
        </div>
    </div>
</div>
<!--end row-->
<div class="row">
    <div class="col-xl-4">
        <div class="card radius-10 overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="">
                        <p class="mb-1">Всего опубликовано туров: </p>
                        <h4 class="mb-0">
                            <?= $model->getCountTour(TourCore::STATUS_PUBLISHED) ?>
                        </h4>
                    </div>
                    <div class="ms-auto">
                        <p class="mb-0 font-13 text-white">За месяц</p>
                        <p class="mb-0 font-13">
                            <?= $model->getCountTour(TourCore::STATUS_PUBLISHED, true) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card radius-10 overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="">
                        <p class="mb-1">Ваш статус:</p>
                        <h4 class="mb-0">
                            <?= Yii::$app->user->identity->statusText ?>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card radius-10 overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="">
                        <p class="mb-1">Вы на сервисе:</p>
                        <h4 class="mb-0">
                            <?= Yii::$app->user->identity->daysSinceRegistration ?>
                            дней
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let statisticCountSalesMonth = <?= $model->getCountSalesMonth() ?>;
    let statisticAmountAllMonth = <?= $model->getAmountAllMonth() ?>;
    let statisticCountTourWaitPaymentAllMonth = <?= $model->getCountTourWaitPaymentAllMonth() ?>;
    let statisticDataCountCarts = <?= $model->getCountCartsAllMonth() ?>;
</script>

<?php
    $this->registerJsFile('js/charts/statistics.js', [
        'depends' => [\managers\frontend\assets\MainAsset::className()],
    ]);
?>