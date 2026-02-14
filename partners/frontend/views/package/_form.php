<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use mihaildev\ckeditor\CKEditor;

/* @var $model common\models\Package */
/* @var $packageCountry common\models\PackageCountry */
?>

<?php $form = ActiveForm::begin(['id' => 'package-form']); ?>
    <div class="form-body mt-4">
        <div id="smartwizard">
            <div id="step-1" class="tab-pane" role="tabpanel" aria-labelledby="step-1">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="border border-3 p-4 rounded">
                            <div class="mb-3">
                                <?= $form->field($model, 'name', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Название']) ?>
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'price_adult', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена за взрослого']) ?>
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'price_adult_sale', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена за взрослого (акция)']) ?>
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'price_child', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена за ребенка']) ?>
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'price_child_sale', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена за ребенка (акция)']) ?>
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'price_baby', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена за младенца']) ?>
                            </div>
                            <div class="mb-3">
                                <?= $form->field($model, 'price_baby_sale', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Цена за младенца (акция)']) ?>
                            </div>
                            <!--div class="mb-3"-->
                                <!--?= $form->field($model, 'nutrition', ['labelOptions' => ['class' => 'form-label']])->textInput(['autofocus' => true, 'placeholder' => 'Питание']) ?-->
                            <!--/div-->

<!--                            <div class="mb-3">-->
<!--                                --><?php //= $this->render('_form_country', ['packageCountry' => $packageCountry, 'form' => $form]) ?>
<!--                            </div>-->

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
                        </div>

                        <?= $form->field($model, 'nutrition')->hiddenInput(['value' => '-'])->label(false) ?>
                        <?= $form->field($model, 'ticket_desc')->hiddenInput(['value' => '-'])->label(false) ?>
                        <?= $form->field($model, 'agent_type_price')->hiddenInput()->label(false) ?>
                        <?= Html::submitButton('Опубликовать', ['class' => 'btn sw-btn-next', 'style' => 'background-color: #009688 !important; border: 1px solid #009688 !important; width: 150px; text-align: center !important; color: #ffffff; margin-top: 12px; margin-left: auto; display: block;']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>