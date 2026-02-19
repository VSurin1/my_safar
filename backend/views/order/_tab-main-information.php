<?php

use common\helpers\CurrencyHelper;
use common\helpers\tour\TourPriceHelper;
use common\models\Order;
use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\service\AdditionalService;
use common\models\OrderInvoices;

/* @var $this yii\web\View */
/* @var $model common\models\Order */
/* @var $modelOrderFile common\models\OrderFile */
/* @var $modelAdditionalService AdditionalService */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Роль',
                'value' => function (Order $model) {
                        if ($model->user->firstRole->description == 'Пользователь') {
                            return 'Турист';
                        } else {
                            return ($model->user->firstRole->description);
                        }
                    }
            ],
            [
                'label' => 'Ваш агент',
                'visible' => $model->user->isSubAgent(),
                'format' => 'raw',
                'value' => function (Order $model) {
                        if (empty($model->user->subAgent->agent)) {
                            return null;
                        }

                        $agentFullName = $model->user->subAgent->agent->userDetail->getFullName() ?? '';
                        $agentEmail = $model->user->subAgent->agent->email ?? '';

                        return $agentEmail ? '<strong>' . $agentFullName . ' (' . $agentEmail . ')' . '</strong>' : '';
                    }
            ],
            [
                'attribute' => 'status',
                'contentOptions' => [
                    'class' => ($model->status == $model::STATUS_PAID) ? 'bg-green' : ''
                ],
                'captionOptions' => [
                    'class' => ($model->status == $model::STATUS_PAID) ? 'bg-green' : ''
                ],
                'value' => function (Order $model) {
                        return $model->textStatus;
                    }
            ],
            [
                'attribute' => 'agent_percentage',
                'value' => function (Order $model) {
                        return $model->agent_percentage . '%';
                    },
                'visible' => $model->agent_percentage !== null,
            ],
            [
                'attribute' => 'full_name',
                'label' => 'ФИО',
                'value' => function (Order $model) {
                        if (!empty(current($model->user->userDetail)['full_name'])) {
                            return (current($model->user->userDetail)['full_name']);
                        } else {
                            return ($model->user->userDetail->last_name . ' ' . $model->user->userDetail->first_name . ' ' . $model->user->userDetail->middle_name);
                        }

                    }
            ],
            [
                'attribute' => 'email',
                'format' => 'email',
                'value' => function (Order $model) {
                        return ($model->email ? $model->email : current($model->orderCustomer)->email);
                    }
            ],
            [
                'attribute' => 'phone',
                'label' => 'Телефон',
                'value' => function (Order $model) {
                        return ($model->customer_phone ? $model->customer_phone : current($model->orderCustomer)->phone);
                    }
            ],
            [
                'label' => 'Стоимость',
                'format' => 'raw',
                'value' => function (Order $model) {
                        $modelTourPriceHelper = new TourPriceHelper(current($model->orderItems)->model->modelTour, [
                            'countAdults' => current($model->orderItems)->model->prepareDataForOrder['number_of_adults'],
                            'countChildren' => current($model->orderItems)->model->prepareDataForOrder['number_of_children'],
                            'countBaby' => current($model->orderItems)->model->prepareDataForOrder['number_of_baby'],
                            'idRoomTypePlacement' => current($model->orderPackage)->types_room,
                            'visaId' => current($model->orderItems)->model->tour_visa_id ?? 1,
                            'foodId' => current($model->orderItems)->model->tour_food_id ?? 1,
                        ]);

                        if ($model->user->isAgent() || $model->user->isSubAgent()) {
                            $price = $modelTourPriceHelper->calculateSalePrice()->getPrice();
                            $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent($model->user)->getPrice();
                        } else {
                            $price = $modelTourPriceHelper->calculatePrice()->getPrice();
                            $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
                        }


                        $price = $model->admin_price ?? $price;
                        $priceWithSale = $model->admin_price_with_sale ?? $priceWithSale;

                        $price += $model->priceAdditionalService;
                        $priceWithSale += $model->priceAdditionalService;

                        $resultCom = "<span style='color: red; margin-left: 15px; text-decoration: line-through;'>" . CurrencyHelper::convertCurrency($price, 'usd', 'uzs', true) . "</span>";
                        $resultCom = CurrencyHelper::convertCurrency($priceWithSale, 'usd', 'uzs', true) . $resultCom;

                        $result = "<span style='color: red; margin-left: 15px; text-decoration: line-through;'>" . Yii::$app->formatter->asCurrency($price, 'USD') . "</span>";
                        $result = Yii::$app->formatter->asCurrency($priceWithSale, 'USD') . $result;

                        $button = '<button type="button" class="btn btn-primary" style="margin-left: 20px;" data-toggle="modal" data-target="#modal-sm--change_price">Отредактировать цену</button>';

                        return $resultCom . ' / (' . $result . ')' . $button;
                    }
            ],
            [
                'attribute' => 'start_date',
                'label' => 'Дата тура',
                'value' => function (Order $model) {
                        return current($model->orderItems)->model->startDate;
                    },
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                        return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                    },
            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                        return Yii::$app->formatter->asDateTime($model->created_at, 'php:M d, Y G:i:s');
                    },
            ],
            [
                'attribute' => 'ticket_number',
                'visible' => $model->status == $model::STATUS_PAID,
            ],
            /* 'comment:ntext', */
        ],
    ]) ?>
</div>

<?php if (!empty($model->admin_price) || !empty($model->admin_price_with_sale)) { ?>
    <div class="panel panel-default" style="padding: 15px">
        <?= $model->admin_price_comment ?>
    </div>
<?php } ?>

<?= \backend\widgets\OrderInvoiceWidget::widget([
    'objectId' => $model->id,
    'type' => OrderInvoices::TYPE_ORDER_TOUR,
    'user' => $model->user,
]) ?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Ваучер',
                'format' => 'raw',
                'visible' => in_array($model->status, [Order::STATUS_PAID, Order::STATUS_DONE]),
                'value' => function (Order $model) {
                        $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/vouchers/$model->id/voucher.pdf";
                        return Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;']);
                    }
            ],
        ],
    ]) ?>
</div>

<?php if (in_array($model->status, [Order::STATUS_PAID, Order::STATUS_DONE])) { ?>
    <div class="panel panel-default">
        <table class="table table-striped table-bordered detail-view">
            <tbody>
                <tr>
                    <th>Генерация бейджев</th>
                    <?php if (\common\services\order\Badge::isGenerated($model)) { ?>
                        <td><a class="btn-success" href="<?= \common\services\order\Badge::getLinkQrArchive($model) ?>"
                                style="padding: 10px;">Скачать</a></td>
                    <?php } else if (\common\services\order\Badge::isGenerated($model) === false) { ?>
                            <td style="padding: 10px; padding-bottom: 20px">
                                Не смогли сгенерировать бейджы для всех туристов, пожалуйста повторите генерацию. Обратите внимание
                                на изображения паспортов и информацию туристов <br><br>
                                <a class="btn-success"
                                    href="/invoices/order-invoice/custom-generate-voucher/?orderId=<?= $model->id ?>"
                                    style="padding: 10px;">Сгенерировать</a>
                            </td>
                    <?php } else { ?>
                            <td>
                                Идет генерация:
                                <img src="/img/icons/spinner.gif" alt="" style="height: 26px;">
                            </td>
                    <?php } ?>
                </tr>
            </tbody>
        </table>
    </div>
<?php } ?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'title',
                'label' => 'Пакет',
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->title;
                }
            ],
            [
                'attribute' => 'start_date',
                'label' => 'Заезд',
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->startDate . ' ' . current($model->orderItems)->model->tours['start_time'];
                }
            ],
            [
                'attribute' => 'number_of_nights',
                'label' => 'Ночей',
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->numberOfNights;
                }
            ],
            [
                'attribute' => 'transfer',
                'label' => 'Трансфер',
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->tourCore->transfer->title;
                }
            ],
            [
                'attribute' => 'food',
                'label' => 'Питание',
                'value' => function (Order $model) {
                    $tourFoodId = current($model->orderItems)->model->tour_food_id;
                    return current($model->orderItems)->model->modelTour->getFoodArrayForDropdown($tourFoodId);
                }
            ],
            [
                'attribute' => 'placement',
                'label' => 'Размещение',
                'value' => function (Order $model) {
                    return current($model->orderPackage)->typesRoomNameX;
                }
            ],
            [
                'attribute' => 'package',
                'label' => 'Проживание в отелях',
                'value' => function (Order $model) {
                    return current($model->orderPackage)->package->name;
                }
            ],
            [
                'attribute' => 'visa',
                'label' => 'Виза',
                'value' => function (Order $model) {
                    $tourVisaId = current($model->orderItems)->model->tour_visa_id;
                    return current($model->orderItems)->model->modelTour->getVisaArrayForDropdown($tourVisaId);
                }
            ],
            [
                'attribute' => 'guide_name',
                'label' => 'Гиды',
                'visible' => current($model->orderItems)->model->modelTour->guide_name || current($model->orderItems)->model->modelTour->second_guide_name,
                'value' => function (Order $model) {
                    if (current($model->orderItems)->model->modelTour->guide_name && current($model->orderItems)->model->modelTour->second_guide_name) {
                        return current($model->orderItems)->model->modelTour->guide_name . ', ' . current($model->orderItems)->model->modelTour->second_guide_name;
                    } else if (current($model->orderItems)->model->modelTour->guide_name || current($model->orderItems)->model->modelTour->second_guide_name) {
                        return current($model->orderItems)->model->modelTour->guide_name ? current($model->orderItems)->model->modelTour->guide_name : current($model->orderItems)->model->modelTour->second_guide_name;
                    }
                }
            ],
            [
                'attribute' => 'insurance',
                'label' => 'Страховка',
                'visible' => current($model->orderItems)->model->modelTour->insurance !== null,
                'value' => function (Order $model) {
                    return current($model->orderItems)->model->modelTour->getInsuranceArrayForDropdown(current($model->orderItems)->model->modelTour->insurance);
                }
            ],
        ],
    ]) ?>
</div>

<?= $this->render('_tabs', ['model' => $model, 'modelAdditionalService' => $modelAdditionalService]) ?>
<?= $this->render('_modal_change_price', ['model' => $model]) ?>