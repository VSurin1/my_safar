<?php
use common\models\Reviews;

/** @var $model Reviews */
?>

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
                    Напишите отзыв об нашем сервисе и получите бонус ($<?= $model->amountBonus ?>) на свой счет!
                </div>
                <div class="modal-window__content d-flex justify-content-center align-items-center">
                    Вы уже оставили отзыв
                </div>
            </div>
        </div>
    </div>
</div>