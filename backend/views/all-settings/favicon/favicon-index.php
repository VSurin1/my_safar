<?php

use common\models\favicon\Favicon;
use common\models\favicon\FaviconItems;
use kartik\file\FileInput;
use kartik\form\ActiveForm;
use yii\helpers\Html;
use wbraganca\dynamicform\DynamicFormWidget;

/* @var $this yii\web\View */
/* @var $model Favicon */
/* @var $modelFaviconItems FaviconItems */
/* @var $form yii\widgets\ActiveForm */

?>

<?php $form = ActiveForm::begin([
    'id' => 'favicon-form',
]); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <?= $form->field($model, "favicon_img")->widget(FileInput::classname(), [
                    'options' => ['accept' => 'image/*', 'multiple' => false],
                    'pluginOptions' => [
                        'initialPreview' => $model->getFaviconImg() ?? '',
                        'initialPreviewAsData'=>true,
                        'showUpload' => false,
                    ]
                ]); ?>
            </div>

            <?php DynamicFormWidget::begin([
                'widgetContainer' => 'dynamicform_wrapper',
                'widgetBody' => '.container-items',
                'widgetItem' => '.item',
                'min' => 0,
                'insertButton' => '.add-item',
                'deleteButton' => '.remove-item',
                'model' => $modelFaviconItems[0],
                'formId' => 'favicon-form',
                'formFields' => [
                    'favicon',
                    'title'
                ],
            ]); ?>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>Динамические favicon</h4>
                    <p>* Динамические иконки с заголовками, это когда вы находитесь на другой вкладке браузера и во вкладке вашего сайта меняются иконки и заголовки.</p>
                </div>
                <div class="panel-body">
                    <div class="container-items">
                        <?php foreach ($modelFaviconItems as $i => $item): ?>
                            <div class="col-lg-6 item">

                                <?= $form->field($item, "[{$i}]favicon")->fileInput(['accept' => 'image/*']) ?>

                                <?php if ($item->favicon) { ?>
                                    <?= Html::img($item->getFaviconLink(), ['style' => 'width: 100px; height: 100px; object-fit: cover;']) ?>
                                <?php } ?>

                                <?= $form->field($item, "[{$i}]title")->textInput(['value'=> $item->title]) ?>

                                <div class="pull-right">
                                    <?= Html::button('-', ['class' => 'btn btn-danger remove-item']) ?>
                                </div>

                                <?php if (!$item->isNewRecord) {
                                    echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);
                                } ?>

                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="add-item btn btn-success btn-sm">Добавить динамический favicon и заголовок к нему</button>
                </div>
            </div>

            <?php DynamicFormWidget::end(); ?>

            <div class="form-group">
                <?= Html::submitButton(($model->isNewRecord ? 'Сохранить' : 'Сохранить'), ['class' => 'btn btn-success ml-3']) ?>
            </div>
        </div>

    </div>
</div>
<?php ActiveForm::end(); ?>
