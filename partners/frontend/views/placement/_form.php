<?php

use kartik\select2\Select2;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model common\models\RoomTypePlacement */
?>

<?php $form = ActiveForm::begin(['id' => 'transfer-type-form']); ?>
    <div class="form-body mt-4">
        <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="border border-3 p-4 rounded">
                        <div class="mb-3">
                            <?= $form->field($model, 'room_id')->widget(Select2::class, [
                                'data' => $model->allRooms,
                                'theme' => Select2::THEME_DEFAULT,
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ])->label('Размещения') ?>
                        </div>
                        <div class="mb-3">
                            <?= $form->field($model, 'price', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена']) ?>
                        </div>
                    </div>

                    <?= Html::submitButton('Опубликовать', ['class' => 'btn sw-btn-next', 'style' => 'background-color: #009688 !important; border: 1px solid #009688 !important; width: 150px; text-align: center !important; color: #ffffff; margin-top: 12px; margin-left: auto; display: block;']) ?>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>