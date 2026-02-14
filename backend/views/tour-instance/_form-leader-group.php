<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $form ActiveForm */
/* @var $model common\models\Tour */
?>

<div class="panel-default">
    <div class="panel-heading">
        Туроператор группы / Название оператора
    </div>
    <div class="panel-body">
        <?= $form->field($model, 'leader_group')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'leader_group_desc')->textarea(['rows' => '6']) ?>

        <?= $form->field($model, 'leader_group_work_experience')->textInput(['maxlength' => true, 'min' => 0, 'type' => 'number']) ?>

        <div class="row">
            <div class="col-lg-2">
                <?= $form->field($model, 'leader_group_img')->fileInput(['accept' => 'image/*']) ?>
            </div>
            <div class="col-lg-4">
                <?php if ($model->leader_group_img) { ?>
                    <img src="<?= $model->getImageLeaderGroup() ?>" style="height: 50px">
                    <?= Html::a(
                        'Удалить',
                        ['tour-instance/delete-image-leader-group', 'id' => $model->id],
                        [
                            'class' => 'text-danger',
                            'data-method' => 'post',
                            'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                        ]
                    ) ?>
                <?php } ?>
            </div>
        </div>

    </div>
</div>