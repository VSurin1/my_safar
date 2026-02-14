<?php
/**
 * @var $this View
 * @var $basketItem BasketItem
 * @var $link bool
 * @var $type integer BuyButton::FOR_USER || BuyButton::FOR_AGENT
 */

use frontend\widgets\BuyButton;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\bootstrap4\Html;
use common\models\BasketItem;
use frontend\widgets\Price;

/**
 * TODO: rating and reviews
 */


$price = Price::widget(['price' => $basketItem->price]);
?>

<?php if ($type == BuyButton::FOR_AGENT): ?>
    <?php $agentPercent = ArrayHelper::getValue(Yii::$app->user->identity->agentGeneralInformation, 'agent_percentage', 0); ?>
<?php endif; ?>

<?php
if ($link) {
    echo Html::a(Yii::t('app', 'Забронировать'), ['basket/add'], [
        'class' => 'search__button btn unique-hover-btn',
        'data-params' => $basketItem->dataForBasket,
        'data-method' => 'post',
        'data-form' => 'basket-form',
    ]);
} else { ?>
    <div class="results-wrapper-list-item-price">
        <span><?= $price ?></span>
    </div>
<?php } ?>
