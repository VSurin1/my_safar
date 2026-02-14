<?php

use common\models\agent\SubAgent;
use frontend\widgets\Loader;
use yii\data\ArrayDataProvider;
use yii\web\View;
use yii\widgets\ListView;
use kartik\select2\Select2;

use frontend\assets\UserOrderAsset;

UserOrderAsset::register($this);

/* @var $this View */
/* @var $dataProvider ArrayDataProvider */

$this->registerCssFile('@web/css/report/sales-report-style.css',
    ['depends' => [UserOrderAsset::class]]);
$this->registerJsFile('@web/js/user/popup-tour/script.js',
    ['depends' => [\yii\web\JqueryAsset::class]]);

$user = Yii::$app->user->identity;
$this->title = Yii::t('app', 'Отчет по продажам');
$this->params['modals'][] = $this->render('../layouts/mobile-modal/_user-sidebar');

$subAgents = SubAgent::find()
    ->with('subAgent')
    ->where(['agent_id' => Yii::$app->user->identity->id])
    ->all();

$subAgentList = [];
foreach ($subAgents as $subAgent) {
    $subAgentFullName = !empty($subAgent->subAgent->userDetail->full_name)
        ? $subAgent->subAgent->userDetail->full_name
        : $subAgent->subAgent->userDetail->last_name . ' ' . $subAgent->subAgent->userDetail->first_name . ' ' . $subAgent->subAgent->userDetail->middle_name;

    $subAgentList[$subAgentFullName] = $subAgentFullName;
}
?>
<?php //TODO: NIKITA добавить переводы на всю страницу ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <?= $this->render('/layouts/adminlte/partials/_confirm_messenger') ?>

                <div class="col-sm-6">
                    <h3><?= Yii::t('app', 'Отчет по продажам') ?></h3>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/"><?= Yii::t('app', 'Главная') ?></a></li>
                        <li class="breadcrumb-item"><?= Yii::t('app', 'Отчет по продажам') ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <?php if ($dataProvider && $dataProvider->getCount() > 0) { ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="form-group row report-block-body"
                             style="margin-bottom: 0; margin-top: 25px;">
                            <div class="report-first-filter">
                                <label
                                        class="col-form-label text-end"><?= Yii::t('app', 'Сортировка по дате:') ?></label>
                                <div>
                                    <input id="date-range" style="width: 200px;"
                                           class="datepicker-here form-control digits"
                                           type="text" data-range="true"
                                           data-multiple-dates-separator=" - "
                                           data-date-format="dd.mm.yyyy"
                                           data-language="en" data-bs-original-title=""
                                           title="" placeholder="<?= Yii::t('app','Выберите даты') ?>">
                                </div>
                            </div>
                            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                                <div class="report-second-filter">
                                    <label class="col-form-label text-end"><?= Yii::t('app', 'Сортировка по сотрудникам:') ?></label>
                                    <div class="report-second-select">
                                        <?php
                                        echo Select2::widget([
                                            'name' => 'employee',
                                            'data' => $subAgentList,
                                            'theme' => Select2::THEME_KRAJEE,
                                            'options' => [
                                                'placeholder' => Yii::t('app','Выберите сотрудника'),
                                                'multiple' => false,
                                                'class' => 'js-example-placeholder-multiple',
                                                'id' => 'employee-select',
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true,
                                                'tags' => true,
                                                'maximumSelectionLength' => 5,
                                            ],
                                        ]);
                                        ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="display" id="report-table">
                                    <thead>
                                    <tr>
                                        <th><?= Yii::t('app', 'Номер заказа') ?></th>
                                        <th><?= Yii::t('app', 'Дата заказа') ?></th>
                                        <th><?= Yii::t('app', 'Тип услуги') ?></th>
                                        <th><?= Yii::t('app', 'Заказчик') ?></th>
                                        <th><?= Yii::t('app', 'Email заказчика') ?></th>
                                        <th><?= Yii::t('app', 'Номер заказчика') ?></th>
                                        <th><?= Yii::t('app', 'Дата тура') ?></th>
                                        <th><?= Yii::t('app', 'Статус') ?></th>
                                        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
                                            <th><?= Yii::t('app', 'Цена клиента') ?></th>
                                            <th><?= Yii::t('app', 'К оплате партнера') ?></th>
                                            <th><?= Yii::t('app', 'Комиссия агента') ?></th>
                                        <?php } else { ?>
                                            <th><?= Yii::t('app', 'Цена по каталогу') ?></th>
                                            <th><?= Yii::t('app', 'Цена со скидкой') ?></th>
                                        <?php } ?>
                                        <th><?= Yii::t('app', 'Кол-во туристов') ?></th>
                                        <th><?= Yii::t('app', 'Имена туристов') ?></th>
                                        <th><?= Yii::t('app', 'Город') ?></th>
                                        <th><?= Yii::t('app', 'Тип размещения') ?></th>
                                        <th><?= Yii::t('app', 'Тип питания') ?></th>
                                        <th><?= Yii::t('app', 'Гид') ?></th>
                                        <th><?= Yii::t('app', 'Отели') ?></th>
                                        <th><?= Yii::t('app', 'Авиакомпания') ?></th>
                                        <th><?= Yii::t('app', 'Виза') ?></th>
                                        <th><?= Yii::t('app', 'Доп услуги') ?></th>
                                        <th><?= Yii::t('app', 'Примечание к заявке') ?></th>
                                        <th><?= Yii::t('app', 'Ваучер') ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?= Loader::widget(['id' => 'order-list-view-loader']); ?>
                                        <?= ListView::widget([
                                            'dataProvider' => $dataProvider,
                                            'itemView' => 'report/_item',
                                            'options' => [
                                                'class' => 'order-requests',
                                            ],
                                            'summary' => false,
                                        ]); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <?= $this->render('report/not_found') ?>
    <?php } ?>
</div>