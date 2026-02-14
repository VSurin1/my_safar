<?php

use common\models\modules\ModulesState;
use common\models\avia\AviaTicketOrder;
use common\models\service\AdditionalService;
use common\models\avia\AviaTicketOrderTourist;
use common\models\avia\AviaTicket;
use common\models\avia\AviaTicketOrderNotes;
use common\models\avia\AviaDirectionService;
use kartik\form\ActiveForm;
use yii\web\View;
use frontend\widgets\CustomPhoneInput;
use common\models\User;
use common\models\UserDetail;
use frontend\helpers\AdminPermission;

/* @var $modelAdditional AdditionalService[] */
/* @var $modelAviaTicketOrder AviaTicketOrder */
/* @var $aviaTicketTo AviaTicket */
/* @var $aviaTicketBack AviaTicket */
/* @var $modelAviaTicketOrderTourists AviaTicketOrderTourist[] */
/* @var $modelUserDetail UserDetail */
/* @var $modelUser User */
/* @var $modelAviaTicketOrderNote AviaTicketOrderNotes */
/* @var $price float */
/* @var $priceWithSale float */
/* @var $agentPrice float */

$this->registerCssFile('@web/css/basket/basket-style.css');
$this->registerJsFile('@web/js/basket/script.js');
$moduleStateAdditionalServices = ModulesState::getState(7);
?>

<div class="bascket">
    <a href="javascript:history.back();" class="bascket__arrow-back">
        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
             viewBox="0 0 330 330" style="enable-background:new 0 0 330 330;" xml:space="preserve">
            <path id="XMLID_224_" d="M325.606,229.393l-150.004-150C172.79,76.58,168.974,75,164.996,75c-3.979,0-7.794,1.581-10.607,4.394
            l-149.996,150c-5.858,5.858-5.858,15.355,0,21.213c5.857,5.857,15.355,5.858,21.213,0l139.39-139.393l139.397,139.393
            C307.322,253.536,311.161,255,315,255c3.839,0,7.678-1.464,10.607-4.394C331.464,244.748,331.464,235.251,325.606,229.393z"/>
                        <g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g>
        </svg>
        <?= Yii::t('app', 'Назад') ?></a>
    <div class="basket__cart-body">
        <div class="basket__box hide-basket">
            <div class="basket__title">
                <?= Yii::t('app', 'Ваш заказ') ?>:
            </div>
            <div class="basket__close">
                <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z"
                          fill="#0F0F0F"/>
                </svg>
            </div>
            <div class="basket__order">
                <div class="order">
                    <div class="order__union_box">
                        <div class="order__union">
                            <div class="order__union_title">
                                <?= $aviaTicketTo->getTitle() ?>
                            </div>
                            <div class="order__union_price">
                                $<?= $priceWithSale ?>
                            </div>
                            <div class="order__union_count">
                                1
                            </div>
                        </div>
                    </div>
                    <div class="order__box">
                        <div class="order__box_block">
                            <div class="order__img">
                                <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg"
                                     style="width: 55px;height: 55px;margin-right: 10px;">
                                    <path d="M20 10L18.5145 17.4276C18.3312 18.3439 18.2396 18.8021 18.0004 19.1448C17.7894 19.447 17.499 19.685 17.1613 19.8326C16.7783 20 16.3111 20 15.3766 20H8.62337C7.6889 20 7.22166 20 6.83869 19.8326C6.50097 19.685 6.2106 19.447 5.99964 19.1448C5.76041 18.8021 5.66878 18.3439 5.48551 17.4276L4 10M20 10H18M20 10H21M4 10H3M4 10H6M6 10H18M6 10L9 4M18 10L15 4M9 13V16M12 13V16M15 13V16"
                                          stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                          style=" stroke: rgb(96 96 96); "></path>
                                </svg>
                            </div>
                        </div>
                        <div class="order__box_block">
                            <div class="order__prices">
                                <div class="order__price" data-price="<?= $priceWithSale ?>">
                                    $<?= $priceWithSale ?>
                                </div>
                                <div class="order__price_agent" data-price="<?= $agentPrice ?>">
                                    $<?= $agentPrice ?>
                                </div>
                            </div>
                            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                                <a href="#" class="order__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
                                <a href="#" class="order__agent_close"><?= Yii::t('app', 'Скрыть цену для агента') ?></a>
                            <?php } elseif (!Yii::$app->user->isGuest && Yii::$app->user->identity->isSubAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                                <a href="#" class="order__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
                                <a href="#" class="order__agent_close"><?= Yii::t('app', 'Скрыть цену для агента') ?></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="basket__open">
    <span><?= Yii::t('app', 'Ваш заказ') ?>
        <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
        <path opacity="0.5"
              d="M10 2C9.0335 2 8.25 2.7835 8.25 3.75C8.25 4.7165 9.0335 5.5 10 5.5H14C14.9665 5.5 15.75 4.7165 15.75 3.75C15.75 2.7835 14.9665 2 14 2H10Z"
              fill="#1C274C"/>
        <path opacity="0.5"
              d="M3.86327 16.2052C3.00532 12.7734 2.57635 11.0575 3.47718 9.90376C4.37801 8.75 6.14672 8.75 9.68413 8.75H14.3148C17.8522 8.75 19.6209 8.75 20.5218 9.90376C21.4226 11.0575 20.9936 12.7734 20.1357 16.2052C19.59 18.3879 19.3172 19.4792 18.5034 20.1146C17.6896 20.75 16.5647 20.75 14.3148 20.75H9.68413C7.43427 20.75 6.30935 20.75 5.49556 20.1146C4.68178 19.4792 4.40894 18.3879 3.86327 16.2052Z"
              fill="#1C274C"/>
        <path d="M15.5805 4.5023C15.6892 4.2744 15.75 4.01931 15.75 3.75C15.75 3.48195 15.6897 3.22797 15.582 3.00089C16.2655 3.00585 16.7983 3.03723 17.2738 3.22309C17.842 3.44516 18.3362 3.82266 18.6999 4.31242C19.0669 4.8065 19.2391 5.43979 19.4762 6.31144L19.5226 6.48181L20.0353 9.44479C19.6266 9.16286 19.0996 8.99533 18.418 8.89578L18.0567 6.80776C17.7729 5.76805 17.6699 5.44132 17.4957 5.20674C17.2999 4.94302 17.0337 4.73975 16.7278 4.62018C16.508 4.53427 16.2424 4.50899 15.5805 4.5023Z"
              fill="#1C274C"/>
        <path d="M8.41799 3.00089C8.31027 3.22797 8.25 3.48195 8.25 3.75C8.25 4.01931 8.31083 4.27441 8.41951 4.50231C7.75766 4.509 7.49208 4.53427 7.27227 4.62018C6.96633 4.73975 6.70021 4.94302 6.50436 5.20674C6.33015 5.44132 6.22715 5.76805 5.94337 6.80776L5.58207 8.89569C4.90053 8.99518 4.37353 9.1626 3.96484 9.44433L4.47748 6.48181L4.52387 6.31145C4.76095 5.4398 4.9332 4.8065 5.30013 4.31242C5.66384 3.82266 6.15806 3.44516 6.72624 3.22309C7.20177 3.03724 7.73449 3.00586 8.41799 3.00089Z"
              fill="#1C274C"/>
        <path d="M8.75 12.75C8.75 12.3358 8.41421 12 8 12C7.58579 12 7.25 12.3358 7.25 12.75V16.75C7.25 17.1642 7.58579 17.5 8 17.5C8.41421 17.5 8.75 17.1642 8.75 16.75V12.75Z"
              fill="#1C274C"/>
        <path d="M16 12C16.4142 12 16.75 12.3358 16.75 12.75V16.75C16.75 17.1642 16.4142 17.5 16 17.5C15.5858 17.5 15.25 17.1642 15.25 16.75V12.75C15.25 12.3358 15.5858 12 16 12Z"
              fill="#1C274C"/>
        <path d="M12.75 12.75C12.75 12.3358 12.4142 12 12 12C11.5858 12 11.25 12.3358 11.25 12.75V16.75C11.25 17.1642 11.5858 17.5 12 17.5C12.4142 17.5 12.75 17.1642 12.75 16.75V12.75Z"
              fill="#1C274C"/>
    </svg></span>
            <a href="#" class="basket__open_btn"><?= Yii::t('app', 'Открыть корзину') ?></a>
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                <a href="#" class="basket__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
            <?php } elseif (!Yii::$app->user->isGuest && Yii::$app->user->identity->isSubAgent() && AdminPermission::adminHasAnyPermission(['backend-manage-maximum-subscription', 'backend-manage-unique-subscription'])) { ?>
                <a href="#" class="basket__agent"><?= Yii::t('app', 'Цена для агента') ?></a>
            <?php } ?>
            <div class="basket__close">
                <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z"
                          fill="#0F0F0F"></path>
                </svg>
            </div>
            <div class="basket__price">
                $<?= $priceWithSale ?>
            </div>
            <div class="agent__price">
                $<?= $agentPrice ?>
            </div>
        </div>
    </div>
    <p class="order__date-tour" style="display: none">
        <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M2.37037 2.5H8.29631C8.95087 2.5 9.4815 1.94035 9.4815 1.25C9.4815 0.55965 8.95087 0 8.29631 0H2.37037C1.06125 0 0 1.11929 0 2.5V12.5C0 13.8807 1.06125 15 2.37037 15H11.8519C13.161 15 14.2222 13.8807 14.2222 12.5V10C14.2222 9.30964 13.6916 8.75 13.0371 8.75C12.3825 8.75 11.8519 9.30964 11.8519 10V12.5H2.37037V2.5ZM15.6529 0.366113C15.1901 -0.122037 14.4396 -0.122037 13.9768 0.366113L7.70372 6.98224L6.76399 5.99111C6.30114 5.50296 5.55073 5.50296 5.08788 5.99111C4.62504 6.47928 4.62504 7.27073 5.08788 7.75889L6.86566 9.63389C7.08793 9.8683 7.38938 10 7.70372 10C8.01805 10 8.31951 9.8683 8.54178 9.63389L15.6529 2.13389C16.1157 1.64572 16.1157 0.854275 15.6529 0.366113Z"
                  fill="#EE1D23" />
        </svg>
        Заезд - <?= Yii::$app->formatter->asDatetime($aviaTicketTo->time_departure, 'php:d.m.Y h:i:s'); ?>
    </p>
    <div class="container">
        <div class="main__basket-body">
            <div class="main__basket-breadcrumbs">
                <span><a href="/"><?= Yii::t('app', 'Главная') ?></a></span> | <span><a href="javascript:history.back();"><?= Yii::t('app', 'Страница авиабилетов') ?></a></span> | <span><?= Yii::t('app', 'Оформление авиабилета') ?></span>
            </div>
            <div class="main__basket-title">
                <h1><?= Yii::t('app', 'Оформление авиабилета') ?></h1>
            </div>

            <?php if (!empty($aviaTicketTo->aviaDirection->desc_for_order_page)) { ?>
                <div class="main__basket-desc-container">
                    <div class="main__basket-title-desc">
                        <?= Yii::t('app', 'Описание') ?>
                    </div>
                    <div class="main__basket-desc-body">
                        <div class="main__basket-desc">
                            <?= $aviaTicketTo->aviaDirection->desc_for_order_page ?>
                        </div>
                        <?php if(!empty($aviaTicketTo->aviaDirection->aviaDirectionMark)) { ?>
                            <div class="main__basket-marks">
                                <?php foreach ($aviaTicketTo->aviaDirection->aviaDirectionMark as $item) { ?>
                                    <div class="mark-item">
                                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_26_133)">
                                                <path d="M9.39998 4.70001C11.985 4.70001 14.1 6.81501 14.1 9.40001C14.1 11.985 11.985 14.1 9.39998 14.1C6.81498 14.1 4.69998 11.985 4.69998 9.40001C4.69998 6.81501 6.81498 4.70001 9.39998 4.70001Z" fill="#444444"/>
                                                <path d="M9.39999 1.175C4.81749 1.175 1.17499 4.8175 1.17499 9.4C1.17499 13.9825 4.81749 17.625 9.39999 17.625C13.9825 17.625 17.625 13.9825 17.625 9.4C17.625 4.8175 13.9825 1.175 9.39999 1.175ZM9.39999 0C14.57 0 18.8 4.23 18.8 9.4C18.8 14.57 14.57 18.8 9.39999 18.8C4.22999 18.8 -1.14441e-05 14.57 -1.14441e-05 9.4C-1.14441e-05 4.23 4.22999 0 9.39999 0Z" fill="#444444"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_26_133">
                                                    <rect width="18.8" height="18.8" fill="white" transform="matrix(-1 0 0 1 18.8 0)"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                        <div class="mark-title">
                                            <?= $item->name ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                        <?php if ($aviaTicketTo->aviaDirection->note_for_order_page) { ?>
                            <div class="main__basket-notation">
                                <?= $aviaTicketTo->aviaDirection->note_for_order_page ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>

            <?php $form = ActiveForm::begin(['options' => ['class' => 'basket-form', 'enctype' => 'multipart/form-data']]) ?>
                <?php if ($modelAdditional && $moduleStateAdditionalServices == 1) { ?>
                    <div class="main__basket-flight-body">
                        <div class="main__basket-flight-title">
                            <?= Yii::t('app', 'Дополнительные услуги') ?>
                        </div>
                        <div class="main__basket-flight-table">
                            <?= $this->render('@frontend/views/common/services/additional-services/form', ['modelAdditional' => $modelAdditional]) ?>
                        </div>
                    </div>
                <?php } ?>

                <div class="main__basket-form-body">
                    <div class="main__basket-form-title">
                        <?= Yii::t('app', 'Информация о туристе') ?>
                    </div>
                    <div class="main__basket-form-message">
                        <?= Yii::t('app', '1. Корректировка ФИО и даты рождения могут вносится со штрафами согласно условий авиакомпании.') ?> <br>
                        <?= Yii::t('app', '2. При существенном изменении ФИО после выписки авиабилетов корректировка невозможна.') ?>
                    </div>
                    <div class="main__basket-form">
                        <div class="main__basket-form-tourists tour-form">
                            <?= $this->render('checkout/_form-tourist', [
                                'form' => $form,
                                'modelAviaTicketOrderTourists' => $modelAviaTicketOrderTourists,
                            ]) ?>
                        </div>
                        <?php if (Yii::$app->user->isGuest) { ?>
                            <div class="order__customer">
                                <div class="basket__form-note-body">
                                    <?php $aviaDirectionServices = AviaDirectionService::find()->where(['avia_direction_id' => $aviaTicketTo->avia_direction_id])->all(); ?>
                                    <?php if (!empty($aviaDirectionServices)) { ?>
                                        <div class="basket__form-note-checkboxs">
                                            <div class="basket__form-note-checkboxs-title">
                                                <?= Yii::t('app', 'Примечание к заявке: услуги под запрос, не гарантировано') ?>
                                            </div>
                                            <div class="basket__form-note-checkboxs-items">
                                                <?php foreach ($aviaDirectionServices as $key => $aviaDirectionService) { ?>
                                                    <div class="note__checkbox-item">
                                                        <input type="checkbox" id="note-<?= $key ?>" name="AviaTicketOrderNotes[<?= $key ?>][note]" value="<?= $aviaDirectionService->name ?>" class="form__custom-checkbox">
                                                        <label for="note-<?= $key ?>" class="form__custom-label">
                                                            <span></span>
                                                            <?= $aviaDirectionService->name ?>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="basket__form-note-textarea <?= $aviaDirectionServices ? 'avia_direction_services_true' : 'avia_direction_services_false' ?>">
                                        <div class="basket__form-note-textarea-title">
                                            <?= Yii::t('app', 'Примечание к заявке') ?>
                                        </div>
                                        <div class="note__textarea">
                                            <?= $form->field($modelAviaTicketOrder, 'note')->textarea()->label(false) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="order__ttitle">
                                    <?= Yii::t('app', 'Заказчик') ?>:
                                </div>
                                <div class="customer__box">
                                    <div class="customer__block">
                                        <div class="customer__block_input_box">
                                            <div class="customer__block_input">
                                                <?= $form->field($modelUserDetail, "full_name", [
                                                    'template' => '{input}<div class="error-text">{error}</div>',
                                                ])->textInput([
                                                    'placeholder' =>  Yii::t('app', 'ФИО'),
                                                ])->label(false) ?>
                                            </div>
                                            <div class="customer__block_input">
                                                <?= $form->field($modelUserDetail, "phone", [
                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                ])->widget(CustomPhoneInput::className(), [
                                                    'jsOptions' => [
                                                        'initialCountry' => 'KG',
                                                        'preferredCountries' => [],
                                                        'separateDialCode' => true,
                                                    ],
                                                    'options' => [
                                                        'style' => 'padding-left: 52px;',
                                                    ],
                                                ])->label(false) ?>
                                            </div>
                                            <div class="customer__block_input">
                                                <?= $form->field($modelUser, "email", [
                                                    'template' => '{input}<div class="error-text">{error}</div>',
                                                ])->textInput([
                                                    'placeholder' =>  Yii::t('app', 'Почта'),
                                                ])->label(false) ?>
                                            </div>
                                            <div class="customer__block_input">
                                                <input type="text" placeholder="<?= Yii::t('app', 'Номер заказа') ?>" class="good" value="<?= random_int(100000, 999999) ?>"
                                                       readonly>
                                            </div>
                                        </div>
                                        <!--                                        <div class="block__personal-data">-->
                                        <!--                                            <div class="block__personal-main">-->
                                        <!--                                                <input type="checkbox" name="personal-data" id="checkbox__personal-data">-->
                                        <!--                                                <label for="personal-data">Согласен на <a href="#" class="btn-privacy-polucy btn__for-personal-data">обработку персональных данных</a></label>-->
                                        <!--                                            </div>-->
                                        <!--                                            <div class="block__personal-error"></div>-->
                                        <!--                                        </div>-->
                                        <div class="basket__form-block-accept">
                                            <div class="block__accept-checkbox-conditions">
                                                <input type="checkbox" id="block-accept__conditions" name="conditions" class="form__custom-checkbox">
                                                <label for="block-accept__conditions" class="form__custom-label">
                                                    <span></span>
                                                    <?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-ticket-registration btn-basket-offerta">условиями оформления авиабилета</a>') ?>
                                                </label>
                                                <div class="error__conditions"></div>
                                            </div>
                                        </div>

                                        <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                                            <button class="btn btn-order-tour unique-hover-btn" type="submit"><?= Yii::t('app', 'Заказать') ?></button>
                                            <div class="btn btn-order-tour-show-modal active unique-hover-btn"><?= Yii::t('app', 'Заказать') ?></div>
                                        <?php } ?>

                                        <?php if (Yii::$app->user->isGuest) { ?>
                                            <?= $this->render('/common/notifications/order/need_auth') ?>
                                        <?php } else if (\common\models\User::checkDetails() === false) { ?>
                                            <?= $this->render('/common/notifications/order/check_details') ?>
                                        <?php } ?>

                                        <div class="info-ourclient" style="display:none; width: 100%; margin-top: 40px; background: #e581817a;padding: 10px 15px;color: #000;border-left: 4px solid #ee1d23;"><?= Yii::t('app', 'Здравствуйте, Вы наш клиент пожалуйста войдите в свой аккаунт и продолжите делать Ваш заказ.') ?></div>
                                        <div class="btn btn-order-tour-show-modal-login btn-open-popup-login" style="display: none"><?= Yii::t('app', 'Войти') ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="order__customer">
                                <div class="basket__form-note-body">
                                    <?php $aviaDirectionServices = AviaDirectionService::find()->where(['avia_direction_id' => $aviaTicketTo->avia_direction_id])->all(); ?>
                                    <?php if (!empty($aviaDirectionServices)) { ?>
                                        <div class="basket__form-note-checkboxs">
                                            <div class="basket__form-note-checkboxs-title">
                                                <?= Yii::t('app', 'Примечание к заявке: услуги под запрос, не гарантировано') ?>
                                            </div>
                                            <div class="basket__form-note-checkboxs-items">
                                                <?php foreach ($aviaDirectionServices as $key => $aviaDirectionService) { ?>
                                                    <div class="note__checkbox-item">
                                                        <input type="checkbox" id="note-<?= $key ?>" name="AviaTicketOrderNotes[<?= $key ?>][note]" value="<?= $aviaDirectionService->name ?>" class="form__custom-checkbox">
                                                        <label for="note-<?= $key ?>" class="form__custom-label">
                                                            <span></span>
                                                            <?= $aviaDirectionService->name ?>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="basket__form-note-textarea <?= $aviaDirectionServices ? 'avia_direction_services_true' : 'avia_direction_services_false' ?>">
                                        <div class="basket__form-note-textarea-title">
                                            <?= Yii::t('app', 'Примечание к заявке') ?>
                                        </div>
                                        <div class="note__textarea">
                                            <?= $form->field($modelAviaTicketOrder, 'note')->textarea()->label(false) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="customer__box">
                                    <div class="customer__block">
                                        <div class="basket__form-block-accept">
                                            <div class="block__accept-checkbox-conditions">
                                                <input type="checkbox" id="block-accept__conditions" name="conditions" class="form__custom-checkbox">
                                                <label for="block-accept__conditions" class="form__custom-label">
                                                    <span></span>
                                                    <?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-ticket-registration btn-basket-offerta">условиями оформления авиабилета</a>') ?>
                                                </label>
                                                <div class="error__conditions"></div>
                                            </div>
                                        </div>

                                        <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                                            <button class="btn btn-order-tour unique-hover-btn" type="submit"><?= Yii::t('app', 'Заказать') ?></button>
                                            <div class="btn btn-order-tour-show-modal active unique-hover-btn"><?= Yii::t('app', 'Заказать') ?></div>
                                        <?php } ?>

                                        <?php if (Yii::$app->user->isGuest) { ?>
                                            <?= $this->render('/common/notifications/order/need_auth') ?>
                                        <?php } else if (\common\models\User::checkDetails() === false) { ?>
                                            <?= $this->render('/common/notifications/order/check_details') ?>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>

<div id="alert-wrapper" class="position-absolute text-center order-confirmation-modal-window">
    <div class="container text-left">
        <div class="popupBack">
            <div class="popup popup-error">
                <div class="popup__close">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="icon_2e34a4d">
                        <path d="M11.9 2.913A.84.84 0 0113.086 4.1L9.187 8l3.9 3.9a.84.84 0 11-1.188 1.187L8 9.187l-3.899 3.9A.84.84 0 112.912 11.9l3.9-3.9-3.9-3.9A.84.84 0 114.1 2.913l3.9 3.9 3.9-3.9z">
                        </path>
                    </svg>
                </div>
                <div class="popup__ico">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" data-test-id="icon" class="icon_0ce8f7f icon_218ee70" aria-hidden="true">
                        <path d="M9.414 7H16V5H8l1.414 2zM9.333 8L8 9.667h1.778c0 1.748 1.22 3.333 3 3.333S16 11.582 16 9.834V8H9.333zM9.272 19.51a5.54 5.54 0 002.287.49h.882A5.56 5.56 0 0018 14.44a.44.44 0 00-.44-.44h-.417l-7.87 5.51zM15.061 14h-8.62a.44.44 0 00-.441.44 5.55 5.55 0 002.154 4.395L15.06 14z">
                        </path>
                    </svg>
                </div>
                <div class="popup__title text-center"><?= Yii::t('app', 'Внимание') ?></div>
                <div class="popup__description">
                    <?= Yii::t('app', 'Просим проверить корректность данных туристов') ?>
                    <br>
                    <br>
                    <button class="btn btn-continue unique-hover-btn"><?= Yii::t('app', 'Понятно') ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$countAdults = Yii::$app->request->get('aviaOrderCountAdults');
$countChildrens = Yii::$app->request->get('aviaOrderCountChildrens');
$countBabys = Yii::$app->request->get('aviaOrderCountBabys');

$this->registerJs("
        function initializeDatepicker(inputElement) {
          return new Datepicker(inputElement, {
            autohide: true,
            startView: 2,
            format: 'dd.mm.yyyy',
            language: currentLang,
          });
        }
        const datepickerElements = document.querySelectorAll('input.date-input');

        datepickerElements.forEach(function (elem) {
          initializeDatepicker(elem);
        });
        
        const basketItems = document.querySelectorAll('.basket__form-container');

        let counter = 1;
    
        basketItems.forEach((item, index) => {
            if (index >= {$countAdults}) {
                if (index < ({$countAdults} + {$countChildrens})) {
                    let selectType = $(item).find('.form__block-person-select .form-group select');
                    let selectedTypeOptionValue = selectType.val();
                    let selectedTypeIndex = selectType.find('option[value=\'' + selectedTypeOptionValue + '\']').index();
                    let nextTypeIndex = selectedTypeIndex + 3;
                    selectType.prop('selectedIndex', nextTypeIndex).trigger('change');
                } else {
                   let selectType = $(item).find('.form__block-person-select .form-group select');
                    let selectedTypeOptionValue = selectType.val();
                    let selectedTypeIndex = selectType.find('option[value=\'' + selectedTypeOptionValue + '\']').index();
                    let nextTypeIndex = selectedTypeIndex + 4;
                    selectType.prop('selectedIndex', nextTypeIndex).trigger('change');
                }
            }
        });
   ", View::POS_READY);
?>

<style>
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
        flex-flow: row wrap;
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
        flex: 0 1 29%;
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
        width: 450px;
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
        width: 450px !important;
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
        width: 450px;
    }
    @media (max-width: 1440px) {
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
            flex: 0 1 28%;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
            width: 28vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
            width: 28vw !important;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
            width: 28vw;
        }
    }
    @media (min-width: 1024px) and (max-width: 1300px) {
        .bascket .bascket__box {
            width: 100vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
            width: 95vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
            flex: 0 1 30%;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
            width: 31vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
            width: 31vw !important;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
            width: 31vw;
        }
    }
    @media (min-width:675px) and (max-width:1024px) {
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
            flex: 0 1 28%;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
            width: 28vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
            width: 28vw !important;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
            width: 28vw;
        }
    }
    @media (max-width:675px) and (min-width:420px) {
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
            flex-flow: row wrap;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block {
            flex: 0 1 28%;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
            width: 90vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
            width: 90vw !important;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
            width: 90vw;
        }
    }
    @media (max-width: 580px) {
        .select2-container--open .select2-dropdown,
        .select2-container {
            width: 170px !important;
        }
    }
    @media (max-width: 420px) {
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
            width: 90vw;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .select2-container--default .select2-selection--single .select2-selection__rendered {
            width: 90vw !important;
        }
        .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
            width: 90vw;
        }
    }
    .additional-service-title {
        display: none;
    }
    .pulse-call__button {
        left: 3%;
    }
</style>
