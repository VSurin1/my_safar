<?php
use yii\widgets\ActiveForm;
use kartik\rating\StarRating;
use yii\helpers\Html;
use common\models\Reviews;

/**
 * @var $model Reviews
 */
?>

<?= $this->render('_btn') ?>

<div class="wrapper-modal-window modal-window__reviews">
    <div class="modal-window">
        <div class="modal-window__popup">
            <p class="modal-window__close" data-key="reviews">
                <img src="/img/icons/close.svg" alt="close">
            </p>
            <div class="modal-window__box">
                <div class="modal-window__title">
                    Оставьте отзыв - получите бонус
                </div>
                <div class="modal-window__subtitle">
                    Напишите отзыв об нашем сервисе и получите бонус ($<?= $model->amountBonus ?>) на свой счет!
                </div>
                <div class="modal-window__content">
                    <?php $form = ActiveForm::begin(); ?>
                        <?= $form->field($model, 'rate')->widget(StarRating::class, [
                            'pluginOptions' => [
                                'theme' => 'krajee-svg',
                                'step' => 1,
                                'showClear' => false,
                                'showCaption' => false,
                            ]
                        ])->label(false); ?>

                        <?= $form->field($model, 'desc')->textarea(['class' => 'modal-window__textarea'])->label(false) ?>

                        <div class="form-group">
                            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                        </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>