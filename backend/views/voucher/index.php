<?php

use yii\helpers\Html;

$this->registerCssFile('@web/css/all-settings/ionicons.min.css');
$this->registerCssFile("@web/css/all-settings/style.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);

/* @var $this yii\web\View */
/* @var $voucherInfo \common\models\voucher\VoucherInfo */
/* @var $voucherContacts \common\models\voucher\VoucherContacts */
/* @var $voucherLogo \common\models\voucher\VoucherLogo */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Настройки';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="voucher-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary">
        <div class="card-body">
            <div class="row">
                <div class="card card-primary"
                     style=" border-top: 0px solid #007bff; box-shadow: 0 0 0px rgba(0, 0, 0, .125), 0 0px 0px rgba(0, 0, 0, .2); margin: 20px;">
                    <ul class="nav nav-tabs" style="display: none;">
                        <li class="nav-item hidden">
                            <a class="nav-link" data-toggle="pill"
                               href="#info" role="tab" aria-controls="info-tab"
                               aria-selected="false">Редактирование информации</a>
                        </li>
                        <li class="nav-item hidden">
                            <a class="nav-link" data-toggle="pill"
                               href="#contacts" role="tab" aria-controls="contacts-tab"
                               aria-selected="false">Контакты</a>
                        </li>
                        <li class="nav-item active">
                            <a class="nav-link" data-toggle="pill"
                               href="#logo" role="tab" aria-controls="logo-tab"
                               aria-selected="false">Логотип</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade" id="info" role="tabpanel"
                             aria-labelledby="info-tab">
                            <h4 style="margin: 25px 0;">Настройка</h4>

                            <?= $this->render('_info-form', [
                                'voucherInfo' => $voucherInfo,
                            ]); ?>
                        </div>
                        <div class="tab-pane fade" id="contacts" role="tabpanel"
                             aria-labelledby="contacts-tab">
                            <h4 style="margin: 25px 0;">Настройка контактных данных в ваучере</h4>

                            <?= $this->render('_contacts-form', [
                                'voucherContacts' => $voucherContacts,
                            ]) ?>
                        </div>
                        <div class="tab-pane fade active in" id="logo" role="tabpanel"
                             aria-labelledby="logo-tab">
                            <h4 style="margin: 0 0 25px 0;">Настройка</h4>

                            <?= $this->render('_logo-form', [
                                'voucherLogo' => $voucherLogo,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>