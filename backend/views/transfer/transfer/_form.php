<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\transfer\TransferBasketInfoAdvantage;
use common\models\transfer\TransferBasketInfoExtra;
use common\models\RBAC;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\Transfer */
/* @var $form yii\widgets\ActiveForm */
/* @var $transferBasketInfoAdvantages TransferBasketInfoAdvantage[] */
/* @var $transferBasketInfoExtra TransferBasketInfoExtra[] */
?>

<div class="transfer-form">
    <?php $form = ActiveForm::begin(['id' => 'transfer-form']); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'place_count')->textInput() ?>

    <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>

    <?php if ((Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION) ||
            Yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION)) && Yii::$app->user->can(RBAC::ROLE_ADMIN)) { ?>
        <label class="control-label">Доход агента</label>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_PERCENT ? 'active' : '' ?>">
                <a class="nav-link <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_PERCENT ? 'active' : '' ?>" data-toggle="tab" data-key="percent" href="#link-1" role="tab">Процент</a>
            </li>
            <li class="nav-item <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_FIX ? 'active' : '' ?>">
                <a class="nav-link <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_FIX ? 'active' : '' ?>" data-toggle="tab" data-key="fix" href="#link-2" role="tab">Фиксированная стоимость</a>
            </li>
        </ul>
        <div class="tab-content mb-5">
            <div class="tab-pane <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_PERCENT ? 'active' : '' ?>" id="link-1" role="tabpanel">
                <?= $form->field($model, 'agent_percent_price')->textInput(['maxlength' => true])->label(false) ?>
            </div>
            <div class="tab-pane <?= $model->agent_type_price == $model::TYPE_AGENT_PRICE_FIX ? 'active' : '' ?>" id="link-2" role="tabpanel">
                <?= $form->field($model, 'agent_fix_price')->textInput(['maxlength' => true])->label(false) ?>
            </div>
        </div>
    <?php } ?>

    <div class="panel panel-default">
        <div class="panel-heading">
            Основная картинка
        </div>
        <div class="panel-body">
            <?= $form->field($model, 'img')->fileInput(['accept' => 'image/*'])->label(false) ?>

            <?php if ($model->img) { ?>
                <img src="<?= $model->getImgLink() ?>" style="height: 50px">
            <?php } ?>
        </div>
    </div>

<!--    <div class="row">-->
<!--        <div class="col-lg-12">-->
<!--            <ul class="nav nav-tabs" role="tablist">-->
<!--                <li class="nav-item active">-->
<!--                    <a class="nav-link active" data-toggle="tab" href="#link-0" role="tab">Информация по трансферу</a>-->
<!--                </li>-->
<!--            </ul>-->
<!--            <div class="panel panel-default">-->
<!--                <div class="tab-content mt-3 mb-5">-->
<!--                    <div class="tab-pane fade  active in" id="link-0" role="tabpanel">-->
<!--                        <div class="container-fluid">-->
<!--                            <div class="row">-->
<!--                                <div class="col-12 p-3">-->
<!--                                    --><?php //= $this->render('_form-advantages', compact('form', 'model', 'transferBasketInfoAdvantages')) ?>
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->

<!--    <div class="row">-->
<!--        <div class="col-lg-12">-->
<!--            <ul class="nav nav-tabs" role="tablist">-->
<!--                <li class="nav-item active">-->
<!--                    <a class="nav-link " data-toggle="tab" href="#link-1" role="tab">Дополнительно</a>-->
<!--                </li>-->
<!--            </ul>-->
<!--            <div class="panel panel-default">-->
<!--                <div class="tab-content mt-3 mb-5">-->
<!--                    <div class="tab-pane fade active in" id="link-1" role="tabpanel">-->
<!--                        <div class="container-fluid">-->
<!--                            <div class="row">-->
<!--                                <div class="col-12 p-3">-->
<!--                                    --><?php //= $this->render('_form-extra', compact('form', 'model', 'transferBasketInfoExtra')) ?>
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->

    <div class="form-group">
        <?= $form->field($model, 'agent_type_price')->hiddenInput()->label(false) ?>
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
