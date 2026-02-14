<?php

use yii\web\View;
use yii\widgets\ActiveForm;
use frontend\widgets\CustomPhoneInput;
use common\models\visa\VisaOrderPerson;
use common\models\UserDetail;
use common\models\User;
use frontend\models\form\visa\VisaOrderForm;
use common\models\service\AdditionalService;
use common\models\modules\ModulesState;
use frontend\helpers\AdminPermission;

/* @var $form ActiveForm */
/* @var $this View */
/* @var $modelVisaOrderPerson VisaOrderPerson[] */
/* @var $modelUserDetail UserDetail */
/* @var $modelUser User */
/* @var $model VisaOrderForm  */
/* @var $modelAdditional AdditionalService */

$this->title = Yii::t('app', 'Заказ визы - Safar Travel');

$this->registerCssFile('@web/css/pages/additional-service/bootstrap.min.css');
$this->registerCssFile('@web/css/basket/basket-style.css');
$this->registerJsFile('@web/js/basket/script.js');

$price = $model->priceWithoutSale;
$priceAgent = $model->fullPrice;
$moduleStateAdditionalServices = ModulesState::getState(7);
?>

<div class="bascket visa-basket">
    <a href="javascript:history.back();" class="bascket__arrow-back">
        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
             viewBox="0 0 330 330" style="enable-background:new 0 0 330 330;" xml:space="preserve">
<path id="XMLID_224_" d="M325.606,229.393l-150.004-150C172.79,76.58,168.974,75,164.996,75c-3.979,0-7.794,1.581-10.607,4.394
	l-149.996,150c-5.858,5.858-5.858,15.355,0,21.213c5.857,5.857,15.355,5.858,21.213,0l139.39-139.393l139.397,139.393
	C307.322,253.536,311.161,255,315,255c3.839,0,7.678-1.464,10.607-4.394C331.464,244.748,331.464,235.251,325.606,229.393z"/>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
            <g>
            </g>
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
                                <?= $model->visaView->title ?>
                            </div>
                            <div class="order__union_price">
                                $<?= $price ?>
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
                                <div class="order__price" data-price="<?= $price ?>">
                                    $<?= $price ?>
                                </div>
                                <div class="order__price_agent" data-price="<?= $priceAgent ?>">
                                    $<?= $priceAgent ?>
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
                $<?= $price ?>
            </div>
            <div class="agent__price">
                $<?= $priceAgent ?>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="main__basket-body">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'basket-form', 'enctype' => 'multipart/form-data']]) ?>
                <div class="main__basket-breadcrumbs">
                    <span><a href="/"><?= Yii::t('app', 'Главная') ?></a></span> | <span><?= Yii::t('app', 'Оформление визы') ?></span>
                </div>
                <div class="main__basket-title">
                    <h1><?= Yii::t('app', 'Оформление заявки на визу') ?></h1>
                </div>
                <div class="main__basket-living-body">
                    <div class="main__basket-living-title">
                        <?= Yii::t('app', 'Детали заказа') ?>
                    </div>
                    <div class="main__basket-living-table">
                        <table>
                            <thead>
                            <tr>
                                <th scope="col"><?= Yii::t('app', 'Гражданин страны') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Вид визы') ?></th>
                                <th scope="col"><?= Yii::t('app', 'Количество человек') ?></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="Гражданин страны"><?= $model->country->title ?></td>
                                    <td data-label="Вид визы"><?= $model->visaView->title ?></td>
                                    <td data-label="Количество человек"><?= $model->people_count ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="main__basket-desc-container">
                    <div class="main__basket-title-desc">
                        <?= Yii::t('app', 'Описание') ?>
                    </div>
                    <div class="main__basket-desc-body">
                        <div class="main__basket-desc">
                            <?= $model->visaView->visa_order_desc ?>
                        </div>
                        <?php if (!empty($model->visaView->visaViewInfoAdvantages)) { ?>
                            <div class="main__basket-marks">
                                <?php foreach ($model->visaView->visaViewInfoAdvantages as $item) { ?>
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
                                            <?= $item->title ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                        <?php if ($model->visaView->visa_order_notation) { ?>
                            <div class="main__basket-notation">
                                <?= $model->visaView->visa_order_desc ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                    <?php if ($modelAdditional && $moduleStateAdditionalServices == 1) { ?>
                        <?= $this->render('@frontend/views/common/services/additional-services/form', ['modelAdditional' => $modelAdditional]) ?>
                    <?php } ?>

                    <div class="main__basket-form-body">
                        <div class="main__basket-form-title main__transfer">
                            <?= Yii::t('app', 'Информация о клиентах') ?>
                        </div>
                        <div class="main__basket-form">
                            <div class="main__basket-form-tourists visa-form">
                                <?php if (Yii::$app->user->isGuest || Yii::$app->user->identity->isAgent()  || Yii::$app->user->identity->isSubAgent()) { ?>
                                    <?php foreach ($modelVisaOrderPerson as $key => $person) { ?>
                                        <div class="basket__form-container <?php if ($key == 0) { echo 'first-item'; } else { echo 'last-item'; } ?>">
                                            <div class="basket__form-tourist-title">
                                                <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
                                            </div>
                                            <div class="basket__form-tourist-body">
                                                <div class="basket__form-left">
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Фамилия по-латински') ?>
                                                        </div>
                                                        <div class="form__block-surname-input form__block-input">
                                                            <?= $form->field($person, "[$key]last_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Имя по-латински') ?>
                                                        </div>
                                                        <div class="form__block-name-input form__block-input">
                                                            <?= $form->field($person, "[$key]first_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->textInput([
                                                                'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist" style="margin: 0;">
                                                        <?= $form->field($person, "[$key]middle_name", [
                                                            'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                        ])->hiddenInput([
                                                            'placeholder' => 'Отчество',
                                                            'value' => '-',
                                                            'autocomplete' => 'off',
                                                        ])->label(false) ?>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Мобильный телефон') ?>
                                                        </div>
                                                        <div class="form__block-phone-input form__block-input">
                                                            <?= $form->field($person, "[$key]phone", [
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
                                                    </div>
                                                </div>
                                                <div class="basket__form-right">
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Скан паспорта') ?>
                                                        </div>
                                                        <div class="form__block-passport-input form__block-file-input form__block-input">
                                                            <?= $form->field($person, "[$key]passport", [
                                                                'template' => '
                                                                    <div class="input-file-type">
                                                                        {input}
                                                                        <label for="visaorderperson-'.$key.'-passport" class="btn-tertiary js-labelFile file__input-label">
                                                                            <i class="fas fa-paperclip"></i>
                                                                            <span class="js-fileName">' .  Yii::t('app', 'Выбрать файл') .'</span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="error__file-input">{error}</div>
                                                                    <div class="success__file-input"></div>
                                                                ',
                                                            ])->fileInput([
                                                                'class' => 'input-file basket-input-file'
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Скан фото') ?>
                                                        </div>
                                                        <div class="form__block-scan-photo-input form__block-file-input form__block-input">
                                                            <?= $form->field($person, "[$key]scan_photo", [
                                                                'template' => '
                                                            <div class="input-file-type">
                                                                {input}
                                                                <label for="visaorderperson-'.$key.'-scan_photo" class="btn-tertiary js-labelFile file__input-label">
                                                                    <i class="fas fa-paperclip"></i>
                                                                    <span class="js-fileName">' .  Yii::t('app', 'Выбрать файл') . '</span>
                                                                </label>
                                                            </div>
                                                            <div class="error__file-input">{error}</div>
                                                            <div class="success__file-input"></div>
                                                        ',
                                                            ])->fileInput([
                                                                'class' => 'input-file basket-input-file'
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-tourist">
                                                        <div class="form__block-field-title">
                                                            <?= Yii::t('app', 'Скан авиабилета') ?>
                                                        </div>
                                                        <div class="form__block-scan-air-ticket-input form__block-file-input form__block-input">
                                                            <?= $form->field($person, "[$key]tour_program", [
                                                                'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-tour_program" class="btn-tertiary js-labelFile file__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл') .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                            ])->fileInput([
                                                                'class' => 'input-file basket-input-file'
                                                            ])->label(false) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } else { ?>
                                    <?php foreach ($modelVisaOrderPerson as $key => $person) { ?>
                                        <?php if ($key == 0) { ?>
                                            <div class="basket__form-container first-item">
                                                <div class="basket__form-tourist-title">
                                                    <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
                                                </div>
                                                <div class="basket__form-tourist-body">
                                                    <div class="basket__form-left">
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Фамилия по-латински') ?>
                                                            </div>
                                                            <div class="form__block-surname-input form__block-input">
                                                                <?= $form->field($person, "[$key]last_name", [
                                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                                ])->textInput([
                                                                    'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                                                                    'autocomplete' => 'off',
                                                                    'value' => Yii::$app->user->identity->userDetail->last_name,
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Имя по-латински') ?>
                                                            </div>
                                                            <div class="form__block-name-input form__block-input">
                                                                <?= $form->field($person, "[$key]first_name", [
                                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                                ])->textInput([
                                                                    'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                                                                    'autocomplete' => 'off',
                                                                    'value' => Yii::$app->user->identity->userDetail->first_name,
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist" style="margin: 0;">
                                                            <?= $form->field($person, "[$key]middle_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->hiddenInput([
                                                                'placeholder' => 'Отчество',
                                                                'value' => '-',
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Мобильный телефон') ?>
                                                            </div>
                                                            <div class="form__block-phone-input form__block-input">
                                                                <?= $form->field($person, "[$key]phone", [
                                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                                ])->widget(CustomPhoneInput::className(), [
                                                                    'jsOptions' => [
                                                                        'initialCountry' => 'KG',
                                                                        'preferredCountries' => [],
                                                                        'separateDialCode' => true,
                                                                    ],
                                                                    'options' => [
                                                                        'style' => 'padding-left: 52px;',
                                                                        'value' => Yii::$app->user->identity->userDetail->phone,
                                                                    ],
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-right">
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Скан паспорта') ?>
                                                            </div>
                                                            <div class="form__block-passport-input form__block-file-input form__block-input">
                                                                <?= $form->field($person, "[$key]passport", [
                                                                    'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-passport" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                                ])->fileInput([
                                                                    'class' => 'input-file basket-input-file'
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Скан фото') ?>
                                                            </div>
                                                            <div class="form__block-scan-photo-input form__block-file-input form__block-input">
                                                                <?= $form->field($person, "[$key]scan_photo", [
                                                                    'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-scan_photo" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                                ])->fileInput([
                                                                    'class' => 'input-file basket-input-file'
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Скан авиабилета') ?>
                                                            </div>
                                                            <div class="form__block-scan-air-ticket-input form__block-file-input form__block-input">
                                                                <?= $form->field($person, "[$key]tour_program", [
                                                                    'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-tour_program" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                                ])->fileInput([
                                                                    'class' => 'input-file basket-input-file'
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } else { ?>
                                            <div class="basket__form-container last-item">
                                                <div class="basket__form-tourist-title">
                                                    <?= Yii::t('app', 'Турист') ?> <?= $key + 1 ?>
                                                </div>
                                                <div class="basket__form-tourist-body">
                                                    <div class="basket__form-left">
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Фамилия по-латински') ?>
                                                            </div>
                                                            <div class="form__block-surname-input form__block-input">
                                                                <?= $form->field($person, "[$key]last_name", [
                                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                                ])->textInput([
                                                                    'placeholder' =>  Yii::t('app', 'Фамилия по-латински'),
                                                                    'autocomplete' => 'off',
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Имя по-латински') ?>
                                                            </div>
                                                            <div class="form__block-name-input form__block-input">
                                                                <?= $form->field($person, "[$key]first_name", [
                                                                    'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                                ])->textInput([
                                                                    'placeholder' =>  Yii::t('app', 'Имя по-латински'),
                                                                    'autocomplete' => 'off',
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist" style="margin: 0;">
                                                            <?= $form->field($person, "[$key]middle_name", [
                                                                'template' => "{input}\n<div class='error-text'>{error}</div>\n",
                                                            ])->hiddenInput([
                                                                'placeholder' => 'Отчество',
                                                                'value' => '-',
                                                                'autocomplete' => 'off',
                                                            ])->label(false) ?>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Мобильный телефон') ?>
                                                            </div>
                                                            <div class="form__block-phone-input form__block-input">
                                                                <?= $form->field($person, "[$key]phone", [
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
                                                        </div>
                                                    </div>
                                                    <div class="basket__form-right">
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Скан паспорта') ?>
                                                            </div>
                                                            <div class="form__block-passport-input form__block-file-input form__block-input">
                                                                <?= $form->field($person, "[$key]passport", [
                                                                    'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-passport" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                                ])->fileInput([
                                                                    'class' => 'input-file basket-input-file'
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Скан фото') ?>
                                                            </div>
                                                            <div class="form__block-scan-photo-input form__block-file-input form__block-input">
                                                                <?= $form->field($person, "[$key]scan_photo", [
                                                                    'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-scan_photo" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                                ])->fileInput([
                                                                    'class' => 'input-file basket-input-file'
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                        <div class="basket__form-tourist">
                                                            <div class="form__block-field-title">
                                                                <?= Yii::t('app', 'Скан авиабилета') ?>
                                                            </div>
                                                            <div class="form__block-scan-air-ticket-input form__block-file-input form__block-input">
                                                                <?= $form->field($person, "[$key]tour_program", [
                                                                    'template' => '
                                                                        <div class="input-file-type">
                                                                            {input}
                                                                            <label for="visaorderperson-'.$key.'-tour_program" class="btn-tertiary js-labelFile scan-passport__input-label">
                                                                                <i class="fas fa-paperclip"></i>
                                                                                <span class="js-fileName">'.  Yii::t('app', 'Выбрать файл')  .'</span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="error__file-input">{error}</div>
                                                                        <div class="success__file-input"></div>
                                                                    ',
                                                                ])->fileInput([
                                                                    'class' => 'input-file basket-input-file'
                                                                ])->label(false) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <?php if (Yii::$app->user->isGuest) { ?>
                                <div class="order__customer">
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
                                                        'placeholder' =>  Yii::t('app', 'ФИО') ,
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
                                                        'placeholder' =>  Yii::t('app', 'Почта') ,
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
                                                <div class="block__accept-checkbox-personal-data">
                                                    <input type="checkbox" id="block-accept__personal-data" name="personal_data" class="form__custom-checkbox">
                                                    <label for="block-accept__personal-data" class="form__custom-label">
                                                        <span></span>
                                                        <?= Yii::t('app', 'Согласен на <a href="#" class="btn-privacy-polucy btn-basket-personal">обработку персональных данных</a>') ?>
                                                    </label>
                                                    <div class="error__personal-data"></div>
                                                </div>
                                                <div class="block__accept-checkbox-conditions">
                                                    <input type="checkbox" id="block-accept__conditions" name="conditions" class="form__custom-checkbox">
                                                    <label for="block-accept__conditions" class="form__custom-label">
                                                        <span></span>
                                                        <?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-offerta btn-basket-offerta">условиями оформления</a>') ?>
                                                    </label>
                                                    <div class="error__conditions"></div>
                                                </div>
                                            </div>

                                            <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                                                <button class="btn unique-hover-btn" type="submit"><?= Yii::t('app', 'Заказать') ?></button>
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
                                    <div class="customer__box">
                                        <div class="customer__block">
                                            <div class="basket__form-block-accept">
                                                <div class="block__accept-checkbox-personal-data">
                                                    <input type="checkbox" id="block-accept__personal-data" name="personal_data" class="form__custom-checkbox">
                                                    <label for="block-accept__personal-data" class="form__custom-label">
                                                        <span></span>
                                                        <?= Yii::t('app', 'Согласен на <a href="#" class="btn-privacy-polucy btn-basket-personal">обработку персональных данных</a>') ?>
                                                    </label>
                                                    <div class="error__personal-data"></div>
                                                </div>
                                                <div class="block__accept-checkbox-conditions">
                                                    <input type="checkbox" id="block-accept__conditions" name="conditions" class="form__custom-checkbox">
                                                    <label for="block-accept__conditions" class="form__custom-label">
                                                        <span></span>
                                                        <?= Yii::t('app', 'Ознакомлен с <a href="#" class="btn-offerta btn-basket-offerta">условиями оформления</a>') ?>
                                                    </label>
                                                    <div class="error__conditions"></div>
                                                </div>
                                            </div>

                                            <?php if (!Yii::$app->user->isGuest && \common\models\User::checkDetails() === true) { ?>
                                                <button class="btn unique-hover-btn" type="submit"><?= Yii::t('app', 'Заказать') ?></button>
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
                </div>
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>

<?php
$this->registerJs('
        function initializeDatepicker(inputElement) {
          return new Datepicker(inputElement, {
            autohide: true,
            startView: 2,
            format: "dd.mm.yyyy",
            language: currentLang,
          });
        }
        const datepickerElements = document.querySelectorAll("input.date-input");

        datepickerElements.forEach(function (elem) {
          initializeDatepicker(elem);
        });
        
        
   ', View::POS_READY);
?>

<style>
    .tourists__block:nth-child(3) {
        display:none;
    }
    .tourists__box {
        flex-wrap: wrap;
        gap: 10px; 
    }

    .tourists__block {
        flex-basis: calc(33.33% - 10px); 
    }

    @media (max-width: 1024px) {
        .tourists__box {
            gap: 5px; 
        }
    }

    @media (max-width: 767px) {
        .tourists__block {
            flex-basis: calc(50% - 10px); 
        }
    }

    @media (max-width: 420px) {
        .tourists__block {
            flex-basis: 100%;
        }
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block .input-file-type {
        width: 100% !important;
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box .tourists__block input {
        width: 100% !important;
    }
    .bascket .bascket__box .bascket__order .order .order__tourists .tourists__block .tourists__box {
        justify-content: flex-start;
    }
    @media (min-width: 1024px) and (max-width: 1280px) {
        .bascket .bascket__box {
            width: 100vw;
        }
    }
    @media (max-width: 580px) {
        .select2-container--open .select2-dropdown,
        .select2-container {
            width: 170px !important;
        }
    }
    @media (max-width: 475px) {
        .visa-order-info {
            top: 30px;
        }
    }
    .pulse-call__button {
        left: 3%;
    }
    #popupCall {
        left: 2%;
        right: inherit;
    }
</style>
