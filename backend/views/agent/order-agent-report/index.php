<?php

use yii\helpers\Html;
use yii\web\View;
use yii\grid\GridView;

\backend\assets\DataPickerRangeAsset::register($this);

$this->title = 'Отчет для агентов';

$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="d-flex" style="justify-content: space-between">
        <div>
            <?= Html::button('Показать настройки', ['class' => 'btn btn-success', 'id' => 'show-filters']); ?>
            <?= Html::button('Скрыть настройки', ['class' => 'btn btn-success', 'id' => 'hide-filters', 'style' => 'display:none;']); ?>
            <?= Html::a('Выгрузить отчет', ['/agent/order-agent-report/export'], [
                'class' => 'btn btn-success btn-export-report',
            ]); ?>
        </div>

        <div class="input-group" style="margin-left: 20px;">
            <span style="padding-right: 5px">Сортировка по датам:</span>
            <input type="text" name="daterange" value="" />
        </div>
    </div>
</div>

<div class='filter-row'>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="order_id" checked >ID</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="price" checked >Цена</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="ticket" checked >Авиабилеты</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="visa" checked >Виза</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="insurance" checked >Страховка</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="apartment" checked >Проживание</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="transfer" checked >Трансфер</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="other" checked >Прочие расходы</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="agency_reward" checked >Агентское вознаграждение</label>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'options' => ['style' => 'overflow-x: auto;'],
    'rowOptions' => function ($model, $key, $index, $grid) {
        return [
            'class' => 'data-row',
            'data-order-id' => $model->order_id,
        ];
    },
    'beforeRow' => function ($model, $key, $index, $grid) {
        return Html::tag('tr', Html::tag('td', $model->tour_name . ' / ' . $model->customer, [
            'colspan' => 100,
            'style' => 'background-color:#f5f5f5; font-weight:bold;'
        ]));
    },
    'afterRow' => function ($model, $key, $index, $grid) {
        $firstRow = Html::tag('tr', Html::tag('td', '&nbsp;', [
            'colspan' => 100,
            'style' => 'height: 20px; background-color: transparent;'
        ]));

        $secondRow = Html::tag('tr',
            Html::tag('td', 'ID') .
            Html::tag('td', 'Цена') .
            Html::tag('td', 'Статус') .
            Html::tag('td', 'Авиабилеты') .
            Html::tag('td', 'Виза') .
            Html::tag('td', 'Страховка') .
            Html::tag('td', 'Проживание') .
            Html::tag('td', 'Трансфер') .
            Html::tag('td', 'Прочие расходы') .
            Html::tag('td', 'Агентское вознаграждение') .
            Html::tag('td')
        );

        return $firstRow . $secondRow;
    },
    'columns' => [
        [
            'attribute' => 'order_id',
            'label' => 'ID',
            'headerOptions' => ['class' => 'agent_report--order_id-header-column'],
            'filterOptions' => ['class' => 'agent_report--order_id-filter-column'],
            'contentOptions' => ['class' => 'agent_report--order_id-content-column'],
        ],
        [
            'attribute' => 'price',
            'label' => 'Цена',
            'headerOptions' => ['class' => 'agent_report--price-header-column'],
            'filterOptions' => ['class' => 'agent_report--price-filter-column'],
            'contentOptions' => ['class' => 'agent_report--price-content-column'],
            'value' => function ($model) {
                $price = $model->order->admin_price_with_sale ?? $model->order->admin_price;
                $converted = \common\helpers\CurrencyHelper::convertCurrency($price, 'usd', 'kgs');

                return $price > 1
                    ? $converted
                    : $model->price;
            },
        ],
        [
            'attribute' => 'status',
            'headerOptions' => ['class' => 'agent_report--status-header-column'],
            'filterOptions' => ['class' => 'agent_report--status-filter-column'],
            'contentOptions' => ['class' => 'agent_report--status-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return $model->status === 'approve'
                    ? '<p style="color: #fff;background: #00a65a;border-radius: 25px;padding: 6px 7px;font-size: 12px;white-space: nowrap; display: inline-block; width: max-content; margin: 0;">Обработанный</p>'
                    : '<p style="color: #fff;background: #c89d0c;border-radius: 25px;padding: 6px 7px;font-size:12px;white-space: nowrap; display: inline-block; width: max-content; margin: 0;">Ожидает обработку</p>';
            },
        ],
        [
            'attribute' => 'ticket',
            'headerOptions' => ['class' => 'agent_report--ticket-header-column'],
            'filterOptions' => ['class' => 'agent_report--ticket-filter-column'],
            'contentOptions' => ['class' => 'agent_report--ticket-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][ticket]", $model->ticket, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'attribute' => 'visa',
            'headerOptions' => ['class' => 'agent_report--visa-header-column'],
            'filterOptions' => ['class' => 'agent_report--visa-filter-column'],
            'contentOptions' => ['class' => 'agent_report--visa-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][visa]", $model->visa, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'attribute' => 'insurance',
            'headerOptions' => ['class' => 'agent_report--insurance-header-column'],
            'filterOptions' => ['class' => 'agent_report--insurance-filter-column'],
            'contentOptions' => ['class' => 'agent_report--insurance-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][insurance]", $model->insurance, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'attribute' => 'apartment',
            'headerOptions' => ['class' => 'agent_report--apartment-header-column'],
            'filterOptions' => ['class' => 'agent_report--apartment-filter-column'],
            'contentOptions' => ['class' => 'agent_report--apartment-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][apartment]", $model->apartment, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'attribute' => 'transfer',
            'headerOptions' => ['class' => 'agent_report--transfer-header-column'],
            'filterOptions' => ['class' => 'agent_report--transfer-filter-column'],
            'contentOptions' => ['class' => 'agent_report--transfer-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][transfer]", $model->transfer, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'attribute' => 'other',
            'headerOptions' => ['class' => 'agent_report--other-header-column'],
            'filterOptions' => ['class' => 'agent_report--other-filter-column'],
            'contentOptions' => ['class' => 'agent_report--other-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][other]", $model->other, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'attribute' => 'agency_reward',
            'headerOptions' => ['class' => 'agent_report--agency_reward-header-column'],
            'filterOptions' => ['class' => 'agent_report--agency_reward-filter-column'],
            'contentOptions' => ['class' => 'agent_report--agency_reward-content-column'],
            'format' => 'raw',
            'value' => function ($model) {
                return Html::input('number', "OrderAgentReport[{$model->order_id}][agency_reward]", $model->agency_reward, ['class' => 'form-control', 'step' => '0.01']);
            },
        ],
        [
            'label' => 'Действия',
            'format' => 'raw',
            'value' => function ($model) {
                if ($model->status === 'approve') {
                    return '';
                }

                return Html::button('Проверить', [
                    'class' => 'btn btn-primary',
                    'onclick' => "modalInstance?.openModal({$model->order_id})"
                ]);
            },
        ],
    ],
]); ?>

<?= $this->render('component/view_pdf') ?>

<?php
    $dateStart = Yii::$app->request->get('ReportOrderSearch')['date_start'] ?? date('d.m.Y');
    $dateEnd = Yii::$app->request->get('ReportOrderSearch')['date_end'] ?? date('d.m.Y');
    $autoUpdateInput = !empty(Yii::$app->request->get('ReportOrderSearch')['date_start']) ? true : '';
?>

<?php
$script = <<< JS
$(document).ready(function() {
    // Восстановление состояния из localStorage при загрузке страницы
    $('.column-checkbox-input-show').each(function() {
        let columnHeader = 'agent_report--' + $(this).data('column-id') + '-header-column';
        let columnContent = 'agent_report--' + $(this).data('column-id') + '-content-column';
        let filterContent = 'agent_report--' + $(this).data('column-id') + '-filter-column';
        let savedState = localStorage.getItem(columnHeader); 
        let isVisible = savedState === null ? $(this).prop('checked') : savedState === 'true';

        $(this).prop('checked', isVisible);
        $('.' + columnHeader).toggle(isVisible);
        $('.' + columnContent).toggle(isVisible);
        $('.' + filterContent).toggle(isVisible);
    });

    // Обработчик клика для сохранения состояния
    $('.column-checkbox-input-show').on('click', function() {
        let columnHeader = 'agent_report--' + $(this).data('column-id') + '-header-column';
        let columnContent = 'agent_report--' + $(this).data('column-id') + '-content-column';
        let filterContent = 'agent_report--' + $(this).data('column-id') + '-filter-column';
        let isChecked = $(this).prop('checked');

        $('.' + columnHeader).toggle(isChecked);
        $('.' + columnContent).toggle(isChecked);
        $('.' + filterContent).toggle(isChecked);

        localStorage.setItem(columnHeader, isChecked); 
    });
    
    $('#show-filters').click(function() {
        $('.filter-row').show();
        $('#show-filters').hide();
        $('#hide-filters').show();
    });

    $('#hide-filters').click(function() {
        $('.filter-row').hide();
        $('#show-filters').show();
        $('#hide-filters').hide();
    });
    
    
    // Filter Data range           
    let dateStart = "$dateStart";
    let dateEnd = "$dateEnd";
    let autoUpdateInput = "$autoUpdateInput";
    
    $('input[name="daterange"]').daterangepicker({
        autoUpdateInput: autoUpdateInput ? true : false,
        startDate: dateStart,
        endDate: dateEnd,        
        locale: {
            format: 'DD.MM.YYYY',
            cancelLabel: 'Очистить',
            applyLabel: 'Фильтровать',
        }
    }).on('apply.daterangepicker', function(ev, picker) {
        var formattedStart = picker.startDate.format('DD.MM.YYYY');
        var formattedEnd = picker.endDate.format('DD.MM.YYYY');
        $(this).val(formattedStart + ' / ' + formattedEnd);
        var newUrl = updateUrlParameter(window.location.href, 'ReportOrderSearch[date_start]', formattedStart);
        newUrl = updateUrlParameter(newUrl, 'ReportOrderSearch[date_end]', formattedEnd);
        window.location.href = newUrl;
    }).on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
        var newUrl = removeUrlParameter(window.location.href, 'ReportOrderSearch[date_start]');
        newUrl = removeUrlParameter(newUrl, 'ReportOrderSearch[date_end]');
        window.location.href = newUrl;
    });
    
    // Функция для обновления параметров URL
    function updateUrlParameter(url, paramName, paramValue) {
        var urlParts = url.split('?');
        var baseUrl = urlParts[0];
        var parameters = urlParts[1] ? urlParts[1].split('&') : [];
        var paramFound = false;

        for (var i = 0; i < parameters.length; i++) {
            var paramParts = parameters[i].split('=');
            if (paramParts[0] === paramName) {
                parameters[i] = paramName + '=' + paramValue;
                paramFound = true;
                break;
            }
        }

        if (!paramFound) {
            parameters.push(paramName + '=' + paramValue);
        }

        return baseUrl + '?' + parameters.filter(Boolean).join('&');
    }    

    function removeUrlParameter(url, parameter) {
        var urlparts = url.split('?');
        if (urlparts.length >= 2) {
            // Параметр и значение могут быть закодированы, например, в кириллице или с пробелами
            var prefix = encodeURIComponent(parameter) + '=';
            var pars = urlparts[1].split(/[&;]/g);
    
            // Фильтруем параметры, удаляя нужный
            var newSearch = pars.filter(function(param) {
                return decodeURIComponent(param.split('=')[0]) !== decodeURIComponent(parameter);
            }).join('&');
    
            // Возвращаем базовый URL с новой строкой запроса, если она не пустая
            return urlparts[0] + (newSearch.length > 0 ? '?' + newSearch : '');
        }
        return url;
    }
    
});
JS;
$this->registerJs($script, View::POS_READY);
?>

<style>
    #show-filters, #hide-filters, .btn-export-report {
        margin-bottom: 25px;
        margin-left: 15px;
    }
    .filter-row {
        display: none;
        background-color: #f9f9f9;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-top: 10px;
        margin-bottom: 25px;
    }

    .filter-row label {
        margin-right: 20px;
        font-size: 14px;
        color: #333;
    }

    .filter-row input[type="checkbox"] {
        margin-right: 5px;
    }
    .drp-buttons > .drp-selected {
        display: none;
    }
    .input-group input {
        background: #fff;
        width: 200px;
        height: 35px;
        border: 1px #00a659 solid;
        border-radius: 5px;
    }
    table {
        display: block;
    }

    .table > tbody > tr > td{
        vertical-align: middle;
    }

    .table > tbody > tr > td input{
        width: 100px !important;
    }

    @media (max-height: 750px) {
        iframe {
            max-height: 500px;
        }
    }
</style>

