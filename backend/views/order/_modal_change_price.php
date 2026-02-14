<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $form yii\widgets\ActiveForm */
/* @var $model common\models\Order */
?>

    <div class="modal fade" id="modal-sm--change_price" style="display: none;" aria-hidden="true">
        <?php $form = ActiveForm::begin([
            'id' => 'change-price-form',
            'action' => ['/order/change-price', 'id' => $model->id],
        ]); ?>
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-title"><b>Отредактировать цену</b></span>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?= $form->field($model, 'admin_price')->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    <?= $form->field($model, 'admin_price_with_sale')->textInput(['type' => 'number', 'maxlength' => true]) ?>
                    <?= $form->field($model, 'admin_price_comment')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="modal-footer justify-content-between">
                    <?= Html::submitButton('Добавить', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    $('#change-price-form').on('submit', function(e) {
        $('.field-order-admin_price, .field-order-admin_price_with_sale, .field-order-admin_price_comment')
            .removeClass('has-error')
            .find('.help-block')
            .text('');

        var hasError = false;
        
        if (!$('#order-admin_price').val().trim()) {
            $('#order-admin_price')
                .closest('.form-group')
                .addClass('has-error')
                .find('.help-block')
                .text('Поле не может быть пустым');
            hasError = true;
        }
        
        if (!$('#order-admin_price_with_sale').val().trim()) {
            $('#order-admin_price_with_sale')
                .closest('.form-group')
                .addClass('has-error')
                .find('.help-block')
                .text('Поле не может быть пустым');
            hasError = true;
        }
        
        if (!$('#order-admin_price_comment').val().trim()) {
            $('#order-admin_price_comment')
                .closest('.form-group')
                .addClass('has-error')
                .find('.help-block')
                .text('Поле не может быть пустым');
            hasError = true;
        }
        
        if (hasError) {
            e.preventDefault();
        }
    });
});
JS
);
?>