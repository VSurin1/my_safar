<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\RBAC;

/* @var $aviaDirectionServices common\models\avia\AviaDirectionService[] */
/* @var $aviaDirectionMark common\models\avia\AviaDirectionMark[] */
/* @var $aviaDirectionVoucherNote common\models\avia\AviaDirectionVoucherNote[] */
/* @var $aviaDirectionAgentPrices common\models\avia\AviaDirectionAgentPrices[] */
/* @var $model common\models\avia\AviaDirection */
/* @var $form yii\widgets\ActiveForm */
/* @var $this yii\web\View */
?>

<div class="avia-direction-form">
    <?php $form = ActiveForm::begin(['id' => 'avia-direction-form']); ?>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item active">
                <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Основная информация</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-1" role="tab">Описание для страницы оформления авиабилета</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-2" role="tab">Услуги под запрос</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#link-3" role="tab">Настройка ваучера</a>
            </li>
            <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link-4" role="tab">Доход агента</a>
                </li>
            <?php } ?>
        </ul>

        <div class="tab-content mt-3 mb-5">
            <div class="tab-pane fade active in" id="link-0" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('form/_form-main', [
                                'form' => $form,
                                'model' => $model
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade in" id="link-1" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('form/_form_for_page_order', [
                                'form' => $form,
                                'model' => $model,
                                'aviaDirectionMark' => $aviaDirectionMark,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade in" id="link-2" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('form/_form-services', [
                                'form' => $form,
                                'model' => $model,
                                'aviaDirectionServices' => $aviaDirectionServices,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade in" id="link-3" role="tabpanel">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 p-3">
                            <?= $this->render('form/_form-voucher', [
                                'form' => $form,
                                'model' => $model,
                                'aviaDirectionVoucherNote' => $aviaDirectionVoucherNote,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
                    Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
                <div class="tab-pane fade in" id="link-4" role="tabpanel">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 p-3">
                                <?= $this->render('form/_form-agent-price', [
                                    'form' => $form,
                                    'model' => $model,
                                    'aviaDirectionAgentPrices' => $aviaDirectionAgentPrices,
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="form-group">
            <?= Html::submitButton(($model->id ? 'Сохранить' : 'Добавить'), ['class' => 'btn btn-success']) ?>
        </div>
    <?php ActiveForm::end(); ?>
</div>
