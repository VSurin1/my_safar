<?php

use backend\assets\TransferAsset;
use common\models\Airport;
use common\models\Hotel;
use common\models\Station;
use common\models\Transfer;
use common\models\TransferStation;
use common\models\TransferType;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use kidzen\dynamicform\DynamicFormWidget;
use yii\helpers\Html;
use yii\helpers\Json;

/* @var $this yii\web\View */
/* @var $model common\models\TransferStation */
/* @var $transfers Transfer[] */

$this->title = 'Редактирование трансфера из ' . $model->strType . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Трансфер', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->strType . ' ' . $model->title, 'url' => ['view', 'id' => $model->id, 'type' => $model->type]];
$this->params['breadcrumbs'][] = 'Редактирование';
$transferTypes = TransferType::getArrayForDropdown();

$hotels = Hotel::getArrayForDropdown();
$airports = Airport::getArrayForDropdown();
$stations = Station::getArrayForDropdown();

$hotelsJson = Json::encode($hotels);
$airportsJson = Json::encode($airports);
$stationsJson = Json::encode($stations);

$js = <<<JS
$(document).ready(function () {
    initTransfer({$hotelsJson}, {$airportsJson}, {$stationsJson});
});
JS;
$this->registerJs($js);
TransferAsset::register($this);
?>
<div class="transfer-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="form">
        <?php $form = ActiveForm::begin(['id' => 'transfer']); ?>

        <?php DynamicFormWidget::begin([
            'widgetContainer' => 'dynamicform_wrapper',
            'widgetBody' => '.container-items',
            'widgetItem' => '.item',
            'min' => 0,
            'insertButton' => '.add-item',
            'deleteButton' => '.remove-item',
            'model' => $transfers[0],
            'formId' => 'transfer',
            'formFields' => [
                'airport_id',
            ],
        ]); ?>

        <div class="panel panel-default">
            <div class="panel-heading">
                <span style="font-size: 1.5em;">Станции назначения:</span>
                <button type="button" class="add-item btn btn-success btn-sm pull-right">
                    <i class="glyphicon glyphicon-plus"></i>
                </button>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body container-items">
                <?php foreach ($transfers as $i => $transfer): ?>
                    <div class="row item">
                        <?php
                        switch ($transfer->toType) {
                            case TransferStation::TYPE_STATION:
                                $data = $stations;
                                break;
                            case TransferStation::TYPE_AIRPORT:
                                $data = $airports;
                                break;
                            case TransferStation::TYPE_HOTEL:
                                $data = $hotels;
                                break;
                            default:
                                $data = null;
                        }

                        if (!$transfer->isNewRecord) {
                            echo Html::activeHiddenInput($transfer, "[{$i}]id");
                        }
                        ?>

                        <div class="col-lg-3">
                            <?= $form->field($transfer, "[{$i}]transfer_type_id")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'hideSearch' => true,
                                'data' => $transferTypes,
                                'options' => ['placeholder' => 'Выберите тип трансфера...'],
                            ]); ?>
                        </div>

                        <div class="col-lg-3">
                            <?= $form->field($transfer, "[{$i}]toType")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'hideSearch' => true,
                                'data' => TransferStation::getTypes(),
                                'options' => ['placeholder' => 'Выберите тип остановки...', 'class' => 'transfer-type'],
                            ]); ?>
                        </div>

                        <div class="col-lg-3">
                            <?= $form->field($transfer, "[{$i}]toId")->widget(Select2::class, [
                                'theme' => Select2::THEME_DEFAULT,
                                'data' => $data,
                                'options' => ['placeholder' => 'Выберите остановку...', 'class' => 'station'],
                            ]); ?>
                        </div>

                        <div class="col-lg-3">
                            <?= $form->field($transfer, "[{$i}]price", [
                                'addon' => [
                                    'append' => [
                                        'content' => Html::button('<i class="glyphicon glyphicon-minus"></i>', ['class' => 'btn btn-danger remove-item']),
                                        'asButton' => true,
                                    ],
                                ],
                            ])->textInput(['type' => 'number', 'step' => '0.01', 'maxlength' => true]) ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php DynamicFormWidget::end(); ?>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

</div>
