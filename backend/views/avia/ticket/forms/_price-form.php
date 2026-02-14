<?php

/* @var $this yii\web\View */
/* @var $model common\models\avia\AviaTicket */
/* @var $form yii\widgets\ActiveForm */
/* @var $type string */
?>

<div class="tab-pane fade in" id="link-price" role="tabpanel">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-3">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <?= $form->field($model, "[$type]price_adult")->textInput(['type' => 'number', 'maxlength' => true, 'value' => ($model->price_adult !== null) ? $model->price_adult : 0]) ?>

                        <?= $form->field($model, "[$type]price_adult_sale")->textInput(['type' => 'number', 'maxlength' => true, 'value' => ($model->price_adult_sale !== null) ? $model->price_adult_sale : 0]) ?>

                        <?= $form->field($model, "[$type]price_child")->textInput(['type' => 'number', 'maxlength' => true, 'value' => ($model->price_child !== null) ? $model->price_child : 0]) ?>

                        <?= $form->field($model, "[$type]price_child_sale")->textInput(['type' => 'number', 'maxlength' => true, 'value' => ($model->price_child_sale !== null) ? $model->price_child_sale : 0]) ?>

                        <?= $form->field($model, "[$type]price_baby")->textInput(['type' => 'number', 'maxlength' => true, 'value' => ($model->price_baby !== null) ? $model->price_baby : 0]) ?>

                        <?= $form->field($model, "[$type]price_baby_sale")->textInput(['type' => 'number', 'maxlength' => true, 'value' => ($model->price_baby_sale !== null) ? $model->price_baby_sale : 0]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>