<?php

use kartik\form\ActiveForm;
use kartik\file\FileInput;
use common\models\visa\VisaOrderPerson;

/* @var $modelVisaOrderPerson VisaOrderPerson[] */
/* @var $form ActiveForm */
?>

<ul class="nav nav-tabs" role="tablist">
    <?php foreach ($modelVisaOrderPerson as $key => $person) { ?>
        <li class="nav-item">
            <a class="nav-link <?php echo ($key == 0) ? 'active' : '' ?>" data-toggle="tab" href="#link-<?= $key ?>" data-key="<?= $key ?>" role="tab">Турист <?= $key + 1 ?> </a>
        </li>
    <?php } ?>
</ul>

<div class="tab-content mt-3 mb-5">
    <?php foreach ($modelVisaOrderPerson as $key => $person) { ?>
        <div class="tab-pane fade <?php echo ($key == 0) ? 'show active' : '' ?>" id="link-<?= $key ?>" role="tabpanel" >
            <div class="row">
                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <?= $form->field($person, "[$key]first_name", [
                        'template' => "
                                {label}\n{hint}\n{input}\n{error}\n 
                                <div class='help-block hint-feedback'></div>
                            "
                    ]) ?>
                </div>
                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <?= $form->field($person, "[$key]last_name", [
                        'template' => "
                                {label}\n{hint}\n{input}\n{error}\n 
                                <div class='help-block hint-feedback'></div>
                            "
                    ]) ?>
                </div>
                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <?= $form->field($person, "[$key]middle_name", [
                        'template' => "
                                {label}\n{hint}\n{input}\n{error}\n 
                                <div class='help-block hint-feedback'></div>
                            "
                    ]) ?>
                </div>
                <div class="col-6 mb-6 basket-fileinput-field">
                    <?= $form->field($person, "[$key]passport")->widget(FileInput::classname(), [
                        'options' => ['accept' => 'image/*'],
                        'pluginOptions' => [
                            'uploadUrl' => true,
                            'allowedFileExtensions' =>  ['jpg', 'png','jpeg'],
                            'showUpload' => false,
                            'showRemove' => false
                        ]
                    ]); ?>
                </div>
                <div class="col-6 mb-6 basket-fileinput-field">
                    <?= $form->field($person, "[$key]photo")->widget(FileInput::classname(), [
                        'options' => ['accept' => 'image/*'],
                        'pluginOptions' => [
                            'uploadUrl' => true,
                            'allowedFileExtensions' =>  ['jpg', 'png','jpeg'],
                            'showUpload' => false,
                            'showRemove' => false
                        ]
                    ]); ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<style>
    .delete_tourist {
        color: red;
        position: relative;
        left: -25px;
        cursor: pointer;
    }
    .nav-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .nav-tabs .nav-link {
        width: 130px;
    }
</style>