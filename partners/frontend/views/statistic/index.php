<?php

use common\models\partners\PaUserTransaction;
use frontend\models\PartnerTeamMember;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use partners\frontend\models\rbac\RBAC;

/* @var $model PaUserTransaction */
/* @var $countTourWaitFix int */
/* @var $countTourPublic int */
/* @var $countTourCurrentMonthPublic int */
/* @var $countTourWaitAccept int */
/* @var $modelPartnerTeamMember PartnerTeamMember */
/* @var $filterMemberId int|bool */
?>

<?php if (!in_array(Yii::$app->user->identity->memberRole, [RBAC::ROLE_AGENT, RBAC::ROLE_MANAGER])) { ?>
    <div class="row d-flex align-items-center filter-member">
        <div class="mb-3" style=" font-size: 25px; font-weight: 500; color: #263544; width: 50%; ">
            Статистика по вашим заказам:
        </div>
        <div class="mb-3 d-flex align-items-center" style="width: 35%; margin-left: auto;">
            <?php $form = ActiveForm::begin(); ?>

            <div class="d-flex align-items-center">
                <div>
                    <label class="form-label" style="color: #263544;margin: 0;margin-right: 10px;">Фильтрация:</label>
                </div>
                <div>
                    <?= $form->field($modelPartnerTeamMember, 'filterMember')->widget(Select2::class, [
                        'data' => PartnerTeamMember::getMembersForDropdown(),
                        'theme' => Select2::THEME_DEFAULT,
                        'options' => [
                            'class' => 'single-select partner-filter-select', // Добавляем классы здесь
                        ],
                    ])->label(false) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
<?php } ?>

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
    <div class="col-xl-7 d-flex">
        <div class="card radius-10 w-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <h5 class="mb-1">
                            <i class='bx bxs-calendar'></i>
                            Статистика (За год)
                        </h5>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-3 mt-4">
                    <div class="col">
                        <div>
                            <p class="mb-0">Заработано</p>
                            <h4 class="my-1 text-white">
                                <?= Yii::$app->formatter->asCurrency($model->getAmountCurrentForYear(), 'USD') ?>
                            </h4>
                        </div>
                    </div>
                    <div class="col">
                        <div>
                            <p class="mb-0">Продажи</p>
                            <h4 class="my-1 text-white"><?= $model->getCountSalesCurrentForYear() ?></h4>
                        </div>
                    </div>
                    <div class="col">
                        <div>
                            <p class="mb-0">Ожидают оплаты</p>
                            <h4 class="my-1 text-white"><?= $model->getCountTourWaitPaymentCurrentForYear() ?></h4>
                        </div>
                    </div>
                </div>
                <div id="chart-statistic-years"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5 d-flex">
        <div class="card radius-10 w-100">
            <div class="card-body" style="flex: 0 0 auto;     padding-bottom: 0px;">
                <div class=" d-flex align-items-center">
                    <div>
                        <h5 class="mb-1">Топ продажи (Популярные туры)</h5>
                        <p class="mb-0 font-13"><i class='bx bxs-calendar'></i> За последние 30 дней
                        </p>
                    </div>
                </div>
            </div>
            <div class="product-list p-3 mb-3">
                <?php foreach ($model->getTopSale() as $item) { ?>
                    <div class="row border mx-0 mb-3 py-2 radius-10 cursor-pointer">
                        <div class="col-sm-9 col-xl-8">
                            <div class="d-flex align-items-center">
                                <div class="ms-2">
                                    <h6 class="mb-1"><?= $item['name'] ?></h6>
                                    <p class="mb-0"><?= $item['costTour'] ?> / цена за тур</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm col-xl">
                            <h6 class="mb-1"><?= $item['earned'] ?></h6>
                            <p class="mb-0">Заработано</p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<!--end row-->
<div class="row">
    <?php if (
        !in_array(Yii::$app->user->identity->memberRole, [RBAC::ROLE_AGENT, RBAC::ROLE_MANAGER])
        && !$filterMemberId
    ) { ?>
        <div class="col-xl-4">
            <div class="card radius-10 overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="">
                            <p class="mb-1">Всего опубликовано туров: </p>
                            <h4 class="mb-0"><?= $countTourPublic ?></h4>
                        </div>
                        <div class="ms-auto">
                            <p class="mb-0 font-13 text-white">За месяц</p>
                            <p class="mb-0 font-13"><?= $countTourCurrentMonthPublic ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <div class="col-xl-4">
        <div class="card radius-10 overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="">
                        <p class="mb-1">Ваш статус:</p>
                        <h4 class="mb-0"><?= Yii::$app->user->identity->statusText ?></h4>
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
                        <h4 class="mb-0"><?= Yii::$app->user->identity->daysSinceRegistration ?> дней</h4>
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
    'depends' => [\partners\frontend\assets\MainAsset::className()],
]);

$this->registerJs("
    var selectInput = $('.single-select.partner-filter-select');
    
    selectInput.on('change', function() {
        var selectedValue = $(this).val(); 
        if (selectedValue == 0) {
            location.href = '/';
        } else {
            location.href = '/?filterMemberId=' + selectedValue;
        }        
    });
");
?>

<style>
    .field-partnerteammember-filtermember {
        margin-bottom: 0;
    }
    .filter-member form, .filter-member form > div,
    .filter-member form > div > div:last-child {
        width: 100%;
    }
</style>
