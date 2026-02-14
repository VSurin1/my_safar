<?php
use yii\helpers\Html;
use wbraganca\dynamicform\DynamicFormWidget;
use yii\widgets\ActiveForm;

$this->title = 'Настройки';
?>

<?php $form = ActiveForm::begin(['id' => 'installment-email-form']); ?>

<div class="installment-email-form">
    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper',
        'widgetBody' => '.container-items',
        'widgetItem' => '.item',
        'min' => 0,
        'insertButton' => '.add-item',
        'deleteButton' => '.remove-item',
        'model' => $model[0],
        'formId' => 'installment-email-form',
        'formFields' => [
            'email'
        ],
    ]); ?>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Список почт для получения запросов</h4>
        </div>
        <div class="panel-body">
            <div class="container-items">
                <?php foreach ($model as $i => $item): ?>
                    <div class="col-lg-6 item">
                        
                        <?= $form->field($item, "[{$i}]email")->textInput(['value'=> $item->email]) ?>

                        <div class="pull-right">
                            <?= Html::button('-', ['class' => 'btn btn-danger remove-item']) ?>
                        </div>

                        <?php if (!$item->isNewRecord) {
                            echo $form->field($item, "[{$i}]id")->hiddenInput()->label(false);
                        } ?>
                        
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="add-item btn btn-success btn-sm">Добавить email</button>
        </div>
    </div>

    <?php DynamicFormWidget::end(); ?>

    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
</div>
<?php ActiveForm::end(); ?>