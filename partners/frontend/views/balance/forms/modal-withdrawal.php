<?php

use common\models\partners\PaUserTransaction;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $model PaUserTransaction */
?>

<div class="modal fade" id="exampleDarkModal" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-white">Вывод заработанных средств</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white">
                <div class="p-4 rounded" style="padding-top: 5px!important;">
                    <?php $form = ActiveForm::begin([
                        'id' => 'form-request-withdrawals',
                        'action' => Url::to(['/balance/request-withdrawals/']),
                        'options' => ['class' => 'row g-3 needs-validation'],
                    ]); ?>
                        <div class="col-md-4 position-relative">
                            <label for="validationTooltipUsername" class="form-label">Укажите сумму</label>
                            <div class="input-group">
                                <span class="input-group-text" id="validationTooltipUsernamePrepend">$</span>
                                <?= Html::textInput($model->formName() . '[amount]', $model->amount, ['class' => 'form-control']) ?>
                            </div>
                            <div class="message-input-amount-block" style="display: none;"></div>
                        </div>
                        <div class="col-12">
                            <?= Html::submitButton('Получить средства', ['class' => 'btn btn-light btn-submit-request-withdrawals']) ?>
                        </div>
                    <?php $form->end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = "

    $('#form-request-withdrawals').on('beforeSubmit', function (e) {      
        $('.btn-submit-request-withdrawals').prop('disabled', true);      
        var form = $(this);
        $.ajax({
            url: form.attr('action'),
            type: form.attr('method'),
            data: form.serialize(),
            success: function (response) {            
                if (response.result == 'success') {
                    location.reload();
                    return true;
                }  
                
                $('.message-input-amount-block').text(response.result).show().delay(2000).fadeOut(500);            
                $('.btn-submit-request-withdrawals').prop('disabled', false);                       
            }, error: function(xhr, textStatus) {
                $('.btn-submit-request-withdrawals').prop('disabled', false);     
                $('.message-input-amount-block').text(textStatus).show().delay(2000).fadeOut(500);
            }
        });
        
        return false;
    });
";
$this->registerJs($js);
?>