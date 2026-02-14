<?php
use common\components\PercentageHelper;

/* @var $price float */
/* @var $priceAgent float */
/* @var $timeDeparture float */

$dayUntilDeparture = 7;
if (!empty($timeDeparture)) {
    $dayUntilDeparture = \common\helpers\DateHelper::getDaysUntil($timeDeparture);
}

if ($dayUntilDeparture < 5) {
    echo '<input type="radio" name="Order[prepayment_percentage]" checked value="100" class="d-none">';
    return true;
}
?>

<div class="tabs-price d-none">
    <div class="price__title">
        <?= Yii::t('app', 'Выберите сумму оплаты') ?>:
    </div>
    <div class="price__content">
        <div class="price__box">
            <?php if (false && $dayUntilDeparture >= 7) { ?>
                <div class="price__block">
                    <div class="price__description">
                        <?= Yii::t('app', 'Оплатить сразу') ?>
                    </div>
                    <div class="price__percent">
                        30%
                    </div>
                    <div class="price__value">
                        <?php if (!empty($priceAgent)) { ?>
                            <s>$<?= PercentageHelper::calculate($price, 30) ?></s>&nbsp;&nbsp;
                            $<?= PercentageHelper::calculate($priceAgent, 30) ?>
                        <?php } else { ?>
                            $<?= PercentageHelper::calculate($price, 30) ?>
                        <?php } ?>
                    </div>
                    <input type="radio" name="Order[prepayment_percentage]" value="30">
                </div>
            <?php } ?>

            <?php if (false && $dayUntilDeparture >= 5) { ?>
                <div class="price__block">
                    <div class="price__description">
                        <?= Yii::t('app', 'Оплатить сразу') ?>
                    </div>
                    <div class="price__percent">
                        70%
                    </div>
                    <div class="price__value">
                        <?php if (!empty($priceAgent)) { ?>
                            <s>$<?= PercentageHelper::calculate($price, 70) ?></s>&nbsp;&nbsp;
                            $<?= PercentageHelper::calculate($priceAgent, 70) ?>
                        <?php } else { ?>
                            $<?= PercentageHelper::calculate($price, 70) ?>
                        <?php } ?>
                    </div>
                    <input type="radio" name="Order[prepayment_percentage]" value="70">
                </div>
            <?php } ?>

            <div class="price__block">
                <div class="price__description">
                    <?= Yii::t('app', 'Оплатить сразу') ?>
                </div>
                <div class="price__percent">
                    100%
                </div>
                <div class="price__value">
                    <?php if (!empty($priceAgent)) { ?>
                        <s>$<?= $price ?></s>&nbsp;&nbsp;
                        $<?= $priceAgent ?>
                    <?php } else { ?>
                        $<?= $price ?>
                    <?php } ?>
                </div>
                <input type="radio" name="Order[prepayment_percentage]" value="100" checked="checked" >
            </div>
        </div>
        <div class="price__error d-none">
            <?= Yii::t('app', 'Выберите пожалуйста процент оплаты') ?>
        </div>
    </div>
</div>

<style>
    .tabs-price {
        margin: 35px 0;
        border-top: 1px #d53b48 solid;
        padding-top: 18px;
    }

    .tabs-price .price__title {
        font-size: 22px;
        font-weight: 500;
        color: #000;
        line-height: 20px;
        margin-bottom: 17px;
    }

    .tabs-price .price__content {
        position: relative;
        display: inline-block;
    }

    .tabs-price .price__box {
        display: flex;
        align-items: center;
    }

    .tabs-price .price__block {
        background: #EFEFEF;
        border: 1px #EFEFEF solid;
        margin-right: 15px;
        padding: 15px 30px;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        cursor: pointer;
    }

    .tabs-price .price__description {
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 7px;
    }

    .tabs-price .price__percent {
        font-weight: 400;
    }

    .tabs-price .price__value {
        font-weight: 600;
        margin-top: 8px;
    }

    .tabs-price .price__error {
        font-weight: 400;
        font-size: 13.5px;
        position: absolute;
        right: 16px;
        bottom: -23px;
        color: #d53b48;
    }

    .tabs-price .price__block_active {
        border: 1px #45a149 solid;
    }

    .price__block input[type="radio"] {
        display: none;
    }
</style>

<script>
    document.querySelectorAll('.price__block').forEach(block => {
        block.addEventListener('click', () => {
            $('.price__error').hide();

            const radio = block.querySelector('input[type="radio"]');
            radio.checked = true;

            document.querySelectorAll('.price__block').forEach(b => {
                b.classList.remove('price__block_active');
            });
            block.classList.add('price__block_active');
        });
    });
</script>