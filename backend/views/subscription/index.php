<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Настройки тарифного плана';
$this->params['breadcrumbs'][] = 'Тарифный план';

$this->registerCssFile("@web/css/subscription/style.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);

$this->registerJsFile("@web/js/subscription/imask.min.js", [
    'depends' => [\backend\assets\AppAsset::class],
]);

$this->registerJsFile("@web/js/subscription/main-page.js", [
    'depends' => [\backend\assets\AppAsset::class],
]);
?>
<div class="subscription-index">
    <h1 class="main-title"><?= Html::encode($this->title) ?></h1>

    <div style="padding-bottom: 120px;">
        <div class="row">
            <div class="col-md-3">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <h3 class="profile-username text-center bg-green">
                            <?= $data['subscriptionPlan']['name'] ?>
                        </h3>

                        <?php if ($data['subscriptionPlan']['days'] >= 1) { ?>
                            <p class="text-muted text-center">Активный тариф</p>
                        <?php } else { ?>
                            <p class="text-muted text-center">Ожидание активации</p>
                        <?php } ?>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>Дата старта:</b> <a class="float-right"><?= $data['subscriptionPlan']['dateStart'] ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Дата оплаты:</b> <a class="float-right"><?= $data['subscriptionPlan']['datePayment'] ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Цена:</b> <a class="float-right">$<?= $data['subscriptionPlan']['priceAtMonth'] ?>/за месяц</a>
                            </li>
                            <?php if ($data['subscriptionPlan']['days'] >= 1) { ?>
                                <li class="list-group-item">
                                    <b>Осталось:</b> <a class="float-right"><?= $data['subscriptionPlan']['days'] ?> дней</a>
                                </li>
                            <?php } else { ?>
                                <li class="list-group-item">
                                    <b>Статус:</b>
                                    <div class="float-right bg-red br-12" style=" border-radius: 50px; padding: 1px 10px; font-size: 15px; ">
                                        <?= $data['subscriptionPlan']['statusText'] ?>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->

                <!-- About Me Box -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Инвойс (Счет) для оплаты</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <?php if ($data['subscriptionPlan']['linkToInvoice']) { ?>
                            <div class="btn btn-default btn-file">
                                <a href="/subscription/download" class="btn-link text-secondary">
                                    <i class="far fa-fw fa-file-pdf"></i>
                                    Скачать инвойс
                                </a>
                            </div>
                        <?php } else { ?>
                            <p>
                                Еще не загружен. Обратитесь к своему менеджеру
                            </p>
                        <?php } ?>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header p-2">
                        <ul class="nav nav-pills">
                            <li class="nav-item active">
                                <a class="nav-link" href="#activity" data-toggle="tab">
                                    Продление тарифного плана
                                </a>
                            </li>
                            <li class="nav-item hidden">
                                <a class="nav-link" style="margin-left: 12px;" href="#timeline" data-toggle="tab">
                                    Отчет по активациям
                                </a>
                            </li>
                        </ul>
                    </div><!-- /.card-header -->
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="activity">
                                <div class="card-body" style="padding: 0;">
                                    <div class="row"
                                         style="background: #f4f6f9;border: 1px solid #ced4da;padding-top: 12px;padding-bottom: 12px;margin-bottom: 15px;padding-left: 8px;border-radius: 8px;">
                                        <div class="position-relative p-3 bg-gray"
                                             style="height: auto;border: 1px solid #28a745;background-color: #f8f9fa !important;color: #2a2a2a !important;  width: 170px;">
                                            <div class="ribbon-wrapper" style="color: #ccc;">
                                                <div class="ribbon bg-primary" style="background-color: #28a745 !important;width: 120px;right: 17px;top: 15px;">
                                                    Оформлен
                                                </div>
                                            </div>
                                            <b><?= $data['subscriptionPlan']['name'] ?></b> <br>

                                            <?php if ($data['subscriptionPlan']['days'] >= 1) { ?>
                                                <small>Активный тариф</small>
                                            <?php } else { ?>
                                                <small>Ожидание активации</small>
                                            <?php } ?>
                                        </div>
                                        <div class="col-12 col-sm-8" style="padding-top: 3px; padding-left: 18px;">
                                            <p>Вы оформили тарифный план <b><?= $data['subscriptionPlan']['name'] ?></b>.
                                                Вам доступны способы продления вашего тарифного
                                                плана. Вы можете в любое время продлевать вашу подписку
                                            </p>
                                        </div>
                                    </div>
                                    <div class="card-body" style="padding: 0; margin-top: 25px;">
                                        <?php if ($data['transactionsProcessing']) { ?>
                                            <?php foreach ($data['transactionsProcessing'] as $item) { ?>
                                                <div class="callout callout-info" style="margin-bottom: 25px">
                                                    <h5>
                                                        <i class="fas fa-info"></i> Мы получили запрос на продление:
                                                    </h5>
                                                    Ваш запрос на рассмотрении, после подтверждения ваша подписка будет продлена
                                                </div>
                                            <?php } ?>
                                        <?php } ?>

                                        <h4>Выберите способ оплаты</h4>
                                        <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist"
                                            style="margin-top: 15px;">
                                            <li class="nav-item active">
                                                <a class="nav-link active" id="invoice"
                                                   data-toggle="pill" href="#invoice-pay" role="tab"
                                                   aria-controls="invoice-pay" aria-selected="false">
                                                        Выставление счета
                                                </a>
                                            </li>
                                            <li class="nav-item" style="display:none;">
                                                <a class="nav-link" id="custom-content-below-profile-tab"
                                                   data-toggle="pill" href="#online-pay"
                                                   role="tab" aria-controls="online-pay"
                                                   aria-selected="true">
                                                        Оплата с помощью карты
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="custom-content-below-tabContent">
                                            <div class="tab-pane fade active in" id="invoice-pay"
                                                 role="tabpanel" aria-labelledby="invoice-pay">
                                                <h5 style="margin-top: 23px; margin-bottom: 12px;">
                                                    Оплата с помощью инвойса
                                                </h5>

                                                <?php $form = ActiveForm::begin([
                                                    'action' => ['/subscription/subscribe'],
                                                    'method' => 'post',
                                                    'options' => ['id' => 'subscription_form', 'enctype' => 'multipart/form-data', 'style' => 'margin-top: 25px;'],
                                                ]) ?>
                                                    <div class="row"
                                                         style="margin: 8px 0px; margin-bottom: 15px; justify-content: space-between">
                                                        <div class="col-6"
                                                             style="margin-bottom: 3px;padding: 0; padding-right: 5px;">
                                                            <label for="exampleInputFile">Период продления:</label>
                                                            <select name="period" class="custom-select" id="subscription_period">
                                                                <option value="1">На 1 месяц</option>
                                                                <option value="2">На 2 месяца</option>
                                                                <option value="3">На 3 месяца</option>
                                                                <option value="4">На 4 месяца</option>
                                                                <option value="5">На 5 месяцев</option>
                                                                <option value="6">На 6 месяцев</option>
                                                                <option value="7">На 7 месяцев</option>
                                                                <option value="8">На 8 месяцев</option>
                                                                <option value="9">На 9 месяцев</option>
                                                                <option value="10">На 10 месяцев</option>
                                                                <option value="11">На 11 месяцев</option>
                                                                <option value="12">На 12 месяцев</option>
                                                                <option value="24">На 2 года</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-6" style="padding: 0; padding-left: 5px;">
                                                            <label for="exampleInputFile">Сума оплаты:</label>
                                                            <input name="price" type="text" class="form-control" disabled=""
                                                                   id="subscription_price"
                                                                   style=" background: #ffffff; border: 1px solid #28a745; "
                                                                   data-price="<?= $data['subscriptionPlan']['priceAtMonth'] ?>"
                                                                   value="$<?= $data['subscriptionPlan']['priceAtMonth'] ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">Прикрепить оплаченный инвойс:</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input name="file" type="file" class="custom-file-input" id="subscription_file">
                                                                <label class="custom-file-label" for="subscription_file" id="fileLabel">
                                                                    Выбрать файл
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="subscription_file_add" style="color: limegreen; display: none; ">Файл прикреплен</div>
                                                        <div class="subscription_file_error" style="color: red; display: none; ">Выберите файл</div>
                                                    </div>
                                                    <div class="card-footer"
                                                         style="background: transparent; padding: 0; margin-top: 23px; display: block;">
                                                        <button type="submit" class="btn btn-primary bg-green" style="border: 0;padding: 7px 30px;">
                                                            Отправить
                                                        </button>
                                                    </div>
                                                <?php ActiveForm::end() ?>
                                            </div>

                                            <div class="tab-pane fade" id="online-pay"role="tabpanel" aria-labelledby="custom-content-below-profile-tab">
                                                <h5 style="margin-top: 23px; margin-bottom: 12px;">
                                                    Оплата с помощью карты
                                                </h5>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <form role="form" style="margin-top: 15px;">
                                                            <div class="row" style="margin: 8px 0px; margin-bottom: 5px;">
                                                                <div class="col-md-12" style="padding: 0;">
                                                                    <label for="exampleInputFile">Период продления:</label>
                                                                    <select class="custom-select">
                                                                        <option>На 1 месяц</option>
                                                                        <option>На 2 месяца</option>
                                                                        <option>На 3 месяца</option>
                                                                        <option>На 4 месяца</option>
                                                                        <option>На 5 месяцев</option>
                                                                        <option>На 6 месяцев</option>
                                                                        <option>На 7 месяцев</option>
                                                                        <option>На 8 месяцев</option>
                                                                        <option>На 9 месяцев</option>
                                                                        <option>На 10 месяцев</option>
                                                                        <option>На 11 месяцев</option>
                                                                        <option>На 12 месяцев</option>
                                                                        <option>На 2 года</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-12" style="margin-top: 18px; padding: 0;">
                                                                    <label for="exampleInputFile">Сума оплаты:</label>
                                                                    <input type="text" class="form-control"
                                                                           disabled=""
                                                                           style=" background: #ffffff; border: 1px solid #28a745; "
                                                                           value="$150">
                                                                </div>
                                                                <div class="form-container">
                                                                    <div class="field-container">
                                                                        <label for="name">ФИО</label>
                                                                        <input id="name" maxlength="20" type="text">
                                                                    </div>
                                                                    <div class="field-container">
                                                                        <label for="cardnumber">Номер
                                                                            карты</label><span
                                                                                id="generatecard"></span>
                                                                        <input id="cardnumber" type="text"
                                                                               pattern="[0-9]*"
                                                                               inputmode="numeric">
                                                                        <svg id="ccicon" class="ccicon" width="750"
                                                                             height="471"
                                                                             viewBox="0 0 750 471" version="1.1"
                                                                             xmlns="http://www.w3.org/2000/svg"
                                                                             xmlns:xlink="http://www.w3.org/1999/xlink">

                                                                        </svg>
                                                                    </div>
                                                                    <div class="field-container">
                                                                        <label for="expirationdate">Дата
                                                                            (месяц/год)</label>
                                                                        <input id="expirationdate" type="text"
                                                                               pattern="[0-9]*"
                                                                               inputmode="numeric">
                                                                    </div>
                                                                    <div class="field-container">
                                                                        <label for="securitycode">CVV</label>
                                                                        <input id="securitycode" type="text"
                                                                               pattern="[0-9]*"
                                                                               inputmode="numeric">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card-footer" style="background: transparent; padding: 0; display: block;">
                                                                <button type="submit"
                                                                    class="btn btn-primary bg-green"
                                                                    style="border: 0;padding: 7px 30px;"
                                                                >
                                                                    Отправить
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="container preload">
                                                            <div class="creditcard">
                                                                <div class="front">
                                                                    <div id="ccsingle"></div>
                                                                    <svg version="1.1" id="cardfront"
                                                                         xmlns="http://www.w3.org/2000/svg"
                                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                         x="0px" y="0px" viewBox="0 0 750 471"
                                                                         style="enable-background:new 0 0 750 471;"
                                                                         xml:space="preserve">
                                                                            <g id="Front">
                                                                                <g id="CardBackground">
                                                                                    <g id="Page-1_1_">
                                                                                        <g id="amex_1_">
                                                                                            <path id="Rectangle-1_1_" class="lightcolor grey" d="M40,0h670c22.1,0,40,17.9,40,40v391c0,22.1-17.9,40-40,40H40c-22.1,0-40-17.9-40-40V40
                                                                                    C0,17.9,17.9,0,40,0z"/>
                                                                                        </g>
                                                                                    </g>
                                                                                    <path class="darkcolor greydark"
                                                                                          d="M750,431V193.2c-217.6-57.5-556.4-13.5-750,24.9V431c0,22.1,17.9,40,40,40h670C732.1,471,750,453.1,750,431z"/>
                                                                                </g>
                                                                                <text transform="matrix(1 0 0 1 60.106 295.0121)" id="svgnumber" class="st2 st3 st4">0123 4567 8910 1112</text>
                                                                                <text transform="matrix(1 0 0 1 54.1064 428.1723)" id="svgname"
                                                                                      class="st2 st5 st6">JOHN DOE</text>
                                                                                <text transform="matrix(1 0 0 1 54.1074 389.8793)" class="st7 st5 st8">Имя</text>
                                                                                <text transform="matrix(1 0 0 1 479.7754 388.8793)" class="st7 st5 st8">Дата</text>
                                                                                <text transform="matrix(1 0 0 1 65.1054 241.5)" class="st7 st5 st8">Номер карты</text>
                                                                                <g>
                                                                                    <text transform="matrix(1 0 0 1 574.4219 433.8095)" id="svgexpire"
                                                                                          class="st2 st5 st9">01/23</text>
                                                                                    <text transform="matrix(1 0 0 1 479.3848 417.0097)" class="st2 st10 st11">VALID</text>
                                                                                    <text transform="matrix(1 0 0 1 479.3848 435.6762)" class="st2 st10 st11">THRU</text>
                                                                                    <polygon class="st2" points="554.5,421 540.4,414.2 540.4,427.9 		"/>
                                                                                </g>
                                                                                <g id="cchip">
                                                                                    <g>
                                                                                        <path class="st2" d="M168.1,143.6H82.9c-10.2,0-18.5-8.3-18.5-18.5V74.9c0-10.2,8.3-18.5,18.5-18.5h85.3
                                                                                c10.2,0,18.5,8.3,18.5,18.5v50.2C186.6,135.3,178.3,143.6,168.1,143.6z"/>
                                                                                    </g>
                                                                                    <g>
                                                                                        <g>
                                                                                            <rect x="82" y="70" class="st12" width="1.5" height="60"/>
                                                                                        </g>
                                                                                        <g>
                                                                                            <rect x="167.4" y="70" class="st12" width="1.5" height="60"/>
                                                                                        </g>
                                                                                        <g>
                                                                                            <path class="st12" d="M125.5,130.8c-10.2,0-18.5-8.3-18.5-18.5c0-4.6,1.7-8.9,4.7-12.3c-3-3.4-4.7-7.7-4.7-12.3
                                                                                    c0-10.2,8.3-18.5,18.5-18.5s18.5,8.3,18.5,18.5c0,4.6-1.7,8.9-4.7,12.3c3,3.4,4.7,7.7,4.7,12.3
                                                                                    C143.9,122.5,135.7,130.8,125.5,130.8z M125.5,70.8c-9.3,0-16.9,7.6-16.9,16.9c0,4.4,1.7,8.6,4.8,11.8l0.5,0.5l-0.5,0.5
                                                                                    c-3.1,3.2-4.8,7.4-4.8,11.8c0,9.3,7.6,16.9,16.9,16.9s16.9-7.6,16.9-16.9c0-4.4-1.7-8.6-4.8-11.8l-0.5-0.5l0.5-0.5
                                                                                    c3.1-3.2,4.8-7.4,4.8-11.8C142.4,78.4,134.8,70.8,125.5,70.8z"/>
                                                                                        </g>
                                                                                        <g>
                                                                                            <rect x="82.8" y="82.1" class="st12" width="25.8" height="1.5"/>
                                                                                        </g>
                                                                                        <g>
                                                                                            <rect x="82.8" y="117.9" class="st12" width="26.1" height="1.5"/>
                                                                                        </g>
                                                                                        <g>
                                                                                            <rect x="142.4" y="82.1" class="st12" width="25.8" height="1.5"/>
                                                                                        </g>
                                                                                        <g>
                                                                                            <rect x="142" y="117.9" class="st12" width="26.2" height="1.5"/>
                                                                                        </g>
                                                                                    </g>
                                                                                </g>
                                                                            </g>
                                                                                                                                <g id="Back">
                                                                                                                                </g>
                                                                        </svg>
                                                                </div>
                                                                <div class="back">
                                                                    <svg version="1.1" id="cardback"
                                                                         xmlns="http://www.w3.org/2000/svg"
                                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                         x="0px" y="0px" viewBox="0 0 750 471"
                                                                         style="enable-background:new 0 0 750 471;"
                                                                         xml:space="preserve">
                    <g id="Front">
                        <line class="st0" x1="35.3" y1="10.4" x2="36.7" y2="11"/>
                    </g>
                                                                        <g id="Back">
                                                                            <g id="Page-1_2_">
                                                                                <g id="amex_2_">
                                                                                    <path id="Rectangle-1_2_" class="darkcolor greydark" d="M40,0h670c22.1,0,40,17.9,40,40v391c0,22.1-17.9,40-40,40H40c-22.1,0-40-17.9-40-40V40
                        C0,17.9,17.9,0,40,0z"/>
                                                                                </g>
                                                                            </g>
                                                                            <rect y="61.6" class="st2" width="750"
                                                                                  height="78"/>
                                                                            <g>
                                                                                <path class="st3" d="M701.1,249.1H48.9c-3.3,0-6-2.7-6-6v-52.5c0-3.3,2.7-6,6-6h652.1c3.3,0,6,2.7,6,6v52.5
                    C707.1,246.4,704.4,249.1,701.1,249.1z"/>
                                                                                <rect x="42.9" y="198.6" class="st4"
                                                                                      width="664.1" height="10.5"/>
                                                                                <rect x="42.9" y="224.5" class="st4"
                                                                                      width="664.1" height="10.5"/>
                                                                                <path class="st5"
                                                                                      d="M701.1,184.6H618h-8h-10v64.5h10h8h83.1c3.3,0,6-2.7,6-6v-52.5C707.1,187.3,704.4,184.6,701.1,184.6z"/>
                                                                            </g>
                                                                            <text transform="matrix(1 0 0 1 621.999 227.2734)"
                                                                                  id="svgsecurity"
                                                                                  class="st6 st7">985</text>
                                                                            <g class="st8">
                                                                                <text transform="matrix(1 0 0 1 518.083 280.0879)" class="st9 st6 st10">security code</text>
                                                                            </g>
                                                                            <rect x="58.1" y="378.6" class="st11"
                                                                                  width="375.5" height="13.5"/>
                                                                            <rect x="58.1" y="405.6" class="st11"
                                                                                  width="421.7" height="13.5"/>
                                                                            <text transform="matrix(1 0 0 1 59.5073 228.6099)"
                                                                                  id="svgnameback"
                                                                                  class="st12 st13">John Doe</text>
                                                                        </g>
                </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.tab-pane -->
                            <div class="tab-pane" id="timeline">
                                <div class="timeline timeline-inverse">
                                    <?php foreach ($data['history'] as $item) { ?>
                                        <?php if ($item['type'] === 'time') {  ?>
                                            <div class="time-label">
                                            <span class="bg-red">
                                                <?= $item['date'] ?>
                                            </span>
                                            </div>
                                            <div style="margin-bottom: 42px;">
                                                <i class="fas fa-clock bg-gray"></i>
                                                <div class="timeline-item">
                                                    <span class="time"><i class="fas fa-clock"></i> <?= $item['created_at'] ?></span>
                                                    <h3 class="timeline-header no-border">
                                                        <?= $item['title'] ?>
                                                    </h3>
                                                </div>
                                            </div>
                                        <?php } else { ?>
                                            <div class="time-label">
                                                <span class="bg-green">
                                                    <?= $item['date'] ?>
                                                </span>
                                            </div>
                                            <div style="margin-bottom: 32px;">
                                                <i class="fas fa-user bg-green"></i>
                                                <div class="timeline-item" style="border: transparent;">
                                                    <span class="time"><i class="fas fa-clock"></i> <?= $item['created_at'] ?></span>
                                                    <div class="callout callout-info">
                                                        <h5><i class="fas fa-info"></i> <?= $item['title'] ?></h5>
                                                        <?= $item['desc'] ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- /.tab-pane -->
                        </div>
                        <!-- /.tab-content -->
                    </div><!-- /.card-body -->
                </div>
                <!-- /.nav-tabs-custom -->
            </div>
            <!-- /.col -->
        </div>
    </div>
</div>

<script>
    document.getElementById('subscription_file').addEventListener('change', function() {
        const fileInput = this;
        const fileLabel = document.getElementById('fileLabel');
        const inputGroup = fileInput.closest('.input-group');
        const addFileBlock = document.querySelector('.subscription_file_add');
        const errorFileBlock = document.querySelector('.subscription_file_error');

        if (fileInput.files.length > 0) {
            errorFileBlock.style.display = 'none';
            const fileName = fileInput.files[0].name;
            fileLabel.textContent = fileName;
            inputGroup.classList.add('custom-file-added');
            addFileBlock.style.display = 'block';
        } else {
            fileLabel.textContent = 'Выбрать файл';
            inputGroup.classList.remove('custom-file-added');
            addFileBlock.style.display= 'none';
        }
    });
</script>