<?php

use common\models\avia\AviaTicket;
use common\models\avia\search\AviaTicketForUserSearch;
use frontend\helpers\AdminPermission;

/* @var $aviaTicket AviaTicket */
/* @var $aviaTicketBack AviaTicket|Bool */
/* @var $modelAviaTicketSearch AviaTicketForUserSearch */

$price = $aviaTicket->getAgentPrice($aviaTicketBack);
?>

<?php if (
    !Yii::$app->user->isGuest
    && (
        Yii::$app->user->identity->isAgent()
        || Yii::$app->user->identity->isSubAgent()
    ) && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])
) { ?>
    <div class="agent-sale-price__body">
        <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_1_644)">
                <path d="M6.31576 0.328423L0.378947 6.5975C-0.126316 7.13104 -0.126316 7.96472 0.378947 8.49826L4.26316 12.5999C4.76842 13.1334 5.55791 13.1334 6.06316 12.5999L12 6.33073V1.66227C12 0.928653 11.4316 0.328423 10.7368 0.328423H6.31576ZM10.1053 2.99612C9.75791 2.99612 9.47367 2.69601 9.47367 2.3292C9.47367 1.96239 9.75791 1.66227 10.1053 1.66227C10.4527 1.66227 10.7368 1.96239 10.7368 2.3292C10.7368 2.69601 10.4527 2.99612 10.1053 2.99612Z" fill="var(--red-color)"/>
                <path d="M6.69464 8.66499C5.81046 9.59871 4.86307 8.83172 4.6736 8.66499L4.16833 9.19853L3.78938 8.7984L4.29465 8.26486C4.16833 8.09814 3.3157 6.99769 4.42096 5.86392L5.14728 6.63087C5.02096 6.76428 4.5157 7.29782 5.08412 7.86468C5.5578 8.36491 5.93673 7.96472 5.99989 7.89804C6.78938 7.06437 4.86307 5.6972 6.12622 4.36334C6.88413 3.56303 7.83147 4.02987 8.14729 4.32999L8.68413 3.76311L9.09464 4.19661L8.5578 4.76349C8.77887 5.06361 9.28413 5.99728 8.33673 6.99769L7.61046 6.23074C7.79989 6.03065 8.14729 5.53047 7.76831 5.09696C7.32622 4.63011 6.94729 5.03026 6.88413 5.09696C6.03147 5.96397 7.9578 7.33114 6.69464 8.66499Z" fill="white"/>
            </g>
            <defs>
                <clipPath id="clip0_1_644">
                    <rect width="12" height="13" fill="white"/>
                </clipPath>
            </defs>
        </svg>
        <div class="show-agent-sale-price"><?= Yii::t('app', 'Цена для агента') ?></div>
    </div>

    <div class="show-agent-sale-price__content" style="display: none"><?= Yii::t('app', 'Цена с учетом скидки') ?>: $<?= $price ?></div>
<?php } ?>

<style>
    .agent-sale-price__body {
        display: flex;
        gap: 5px;
        width: max-content;
        margin: 0 auto;
        align-items: center;
        text-align: center;
        font-weight: 500;
        font-size: 11px;
        line-height: 20px;
        color: #616161;
        margin-top: 12px;
        margin-bottom: 12px;
    }
    .show-agent-sale-price {
        display: block;
        margin: 0 auto;
        background: transparent;
        color: var(--red-color);
        cursor: pointer;
    }
    .show-agent-sale-price__content {
        align-items: center;
        text-align: center;
        font-weight: 500;
        font-size: 11px;
        line-height: 20px;
        color: #616161;
        margin-top: -25px;
    }
    .agent-sale-price__body svg {
        margin-bottom: 10px;
    }
</style>