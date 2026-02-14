<?php
use yii\helpers\Html;
use common\models\Reviews;

/** @var $model Reviews */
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
                <div class="modal-window__subtitle mb-4">

                </div>
                <div class="modal-window__content d-flex justify-content-center align-items-center">
                    <?= Html::a(
                        '<span class="profile-menu__btn btn btn-open-popup-login" aria-label="Войти"><span>Войти</span></span>',
                        ['site/login'],
                        ['class' => 'btn-profile']
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>