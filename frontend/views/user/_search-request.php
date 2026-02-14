<?php

use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use frontend\models\form\UserRequestSearchForm;

/* @var $form yii\widgets\ActiveForm */
/* @var $userRequestSearchForm UserRequestSearchForm */
?>

<div class="row">
    <div class="col-12 col-sm-4 offset-sm-8 col-lg-2 offset-lg-10 ">
        <?php $form = ActiveForm::begin(['method' => 'get', 'action' => '/user/requests', 'options' => ['class' => 'user-request-search-form']]); ?>

        <?= $form->field($userRequestSearchForm, "status")->widget(Select2::class, [
            'theme' => Select2::THEME_BOOTSTRAP,
            'data' => \common\models\Order::getCurentStatuses(),
            'options' => ['placeholder' => ''],
            'pluginEvents' => [
                "select2:select" => "function() { $('.user-request-search-form').submit(); }",
            ]
        ])->label(false); ?>

        <?php ActiveForm::end(); ?>
    </div>
</div>