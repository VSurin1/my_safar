<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $additionalServiceSearchModel common\models\service\search\AdditionalServiceSearch */
/* @var $additionalServiceDataProvider yii\data\ActiveDataProvider */

$this->title = 'Дополнительные услуги';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <label>Дополнительные услуги</label>
                <?php Pjax::begin(); ?>

                <?= GridView::widget([
                    'dataProvider' => $additionalServiceDataProvider,
                    'summary' => false,
                    'columns' => [
                        'name',
                        [
                            'attribute' => 'type',
                            'format' => 'raw',
                            'value' => function (\common\models\service\AdditionalService $model) {
                                return $model->getTypes()[$model->type] ?? null;
                            },
                        ],
                        'price',
                        [
                            'attribute' => 'enabled_in_tour',
                            'format' => 'raw',
                            'value' => function ($modelService) use ($model) {
                                if (!empty($modelService->enabled_in_tour) && !empty($model->id)) {
                                    $modelTourCoreAdditionalService = $modelService->getTourCoreAdditionalService($model->id);

                                    return Html::checkbox('enabled_in_tour', $modelTourCoreAdditionalService->enabled, [
                                        'data-service_id' => $modelService->id,
                                        'data-tour_core_id' => $model->id,
                                        'class' => 'ajax-service-display-update',
                                    ]);
                                }

                                return Html::checkbox('TourCoreAdditionalService[]', false, [
                                    'value' => $modelService->id,
                                    'class' => 'ajax-service-display-update',
                                ]);
                            },
                        ],
                    ],
                ]); ?>

                <?php Pjax::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs("
    $(document).ready(function() {
        $('input[type=checkbox].ajax-service-display-update').change(function() {
            let checkboxValue = $(this).prop('checked');
            let serviceId = $(this).data('service_id');
            let tourCoreId = $(this).data('tour_core_id');

            $.ajax({
                url: '/tour-core/ajax-display-update/',
                method: 'POST',
                data: { additional_service_id: serviceId, tour_core_id: tourCoreId, checked: checkboxValue },
                success: function(response) {
                    console.log('Состояние checkbox сохранено.');
                },
                error: function(xhr, status, error) {
                    console.error('Ошибка сохранения состояния checkbox:', error);
                }
            });
        });
    });
");