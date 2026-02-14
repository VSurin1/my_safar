<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;

/* @var $model common\models\TransferType  */
?>

<?php $form = ActiveForm::begin(['id' => 'transfer-type-form']); ?>
    <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
        <div class="row">
            <div class="col-lg-12">
                <div class="border border-3 p-4 rounded">
                    <div class="mb-3">
                        <?= $form->field($model, 'title', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Название']) ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($model, 'place_count', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Кол-во мест']) ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($model, 'price', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена']) ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($model, 'type', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Тип']) ?>
                    </div>
                    <div class="mb-3" style="margin-top: 40px;">
                        <?= $form->field($model, 'desc')->widget(CKEditor::class, [
                            'editorOptions' => [
                                'preset' => 'custom',
                                'toolbarGroups' => [
                                    ['name' => 'clipboard', 'groups' => ['mode','undo']],
                                    ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                                    ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                                    ['name' => 'links'],
                                    ['name' => 'others'],
                                ],
                                'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                            ]
                        ]) ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($model, 'flight_code', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Номер рейса']) ?>
                    </div>
                    <div class="mb-3">
                        <?= $form->field($model, 'pick_up', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Время трансфера']) ?>
                    </div>
                    <div class="mb-3" style="margin-top: 40px;">
                        <?= $form->field($model, 'desc_second')->widget(CKEditor::class, [
                            'editorOptions' => [
                                'preset' => 'custom',
                                'toolbarGroups' => [
                                    ['name' => 'clipboard', 'groups' => ['mode','undo']],
                                    ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                                    ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                                    ['name' => 'links'],
                                    ['name' => 'others'],
                                ],
                                'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor'
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= Html::submitButton('Опубликовать', ['class' => 'btn sw-btn-next', 'style' => 'background-color: #009688 !important; border: 1px solid #009688 !important; width: 150px; text-align: center !important; color: #ffffff; margin-top: 12px; margin-left: auto; display: block;']) ?>
<?php ActiveForm::end(); ?>
