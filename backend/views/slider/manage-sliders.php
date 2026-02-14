<?php
use yii\helpers\Html;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\widgets\ActiveForm;

$this->title = 'Слайдер';
?>

<?php $form = ActiveForm::begin(['id' => 'slider-form']); ?>

<div class="slider-form">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper',
        'widgetBody' => '.container-items',
        'widgetItem' => '.item',
        'min' => 0,
        'insertButton' => '.add-item',
        'deleteButton' => '.remove-item',
        'model' => $model[0],
        'formId' => 'slider-form',
        'formFields' => [
            'img',
            'link'
        ],
    ]); ?>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Slider</h4>
        </div>
        <div class="panel-body">
            <div class="container-items">
                <?php foreach ($model as $i => $item): ?>
                    <div class="col-lg-6 item">

                        <?= $form->field($item, "[{$i}]img")->fileInput(['accept' => 'image/*']) ?>

                        <?= Html::img($item->getImgLink(), ['style' => 'width: 100px; height: 100px; object-fit: cover;']) ?>
                        
                        <?= $form->field($item, "[{$i}]link")->textInput(['value'=> $item->link]) ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-item']) ?>
                        </div>

                        <?php if (!$item->isNewRecord) {
                            echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);
                        } ?>
                        
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="add-item btn btn-success btn-sm">Add Slider Item</button>
        </div>
    </div>

    <?php DynamicFormWidget::end(); ?>

    <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
</div>
<?php ActiveForm::end(); ?>

