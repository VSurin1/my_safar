<?php

use yii\helpers\Html;
use kartik\date\DatePicker;
use backend\models\search\dashboard\ReportOrderSearch;
use yii\data\ArrayDataProvider;
use yii\grid\GridView;
use yii\web\View;

/* @var $dataProvider ArrayDataProvider */
/* @var $searchModel ReportOrderSearch */

\backend\assets\DataPickerRangeAsset::register($this);

$this->title = 'Список заказов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="d-flex">
        <?= Html::button('Показать настройки', ['class' => 'btn btn-success', 'id' => 'show-filters']); ?>
        <?= Html::button('Скрыть настройки', ['class' => 'btn btn-success', 'id' => 'hide-filters', 'style' => 'display:none;']); ?>

        <div class="input-group" style="margin-left: 20px; margin-top: 5px">
            <span style="padding-right: 5px">Сортировка по датам:</span>
            <input type="text" name="daterange" value="" />
        </div>
    </div>
</div>


<div class='filter-row'>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="id" checked >ID</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="created_date" checked >Дата заказа</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="type" checked >Тип услуги</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="type_account" checked >Заказчик</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="fio" checked >Менеджер</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="email" checked >E-Mail заказчика</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="phone" checked >Номер заказчика</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="date" checked >Дата тура</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="status" checked >Статус</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="order_comment" checked >Коммент</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="price_old" checked >Цена клиента</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="price" checked >К оплате партнера</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="agent_commission" checked >Комиссия агента</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="tour_city" checked >Город</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="type_placement" checked >Тип размещения</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="type_food" checked >Тип питания</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="guide" checked >Гид</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="hotel" checked >Отель</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="avia_company" checked >Авиакомпания</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="type_visa" checked >Виза</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="voucher" checked >Ваучер</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="tourist_count" checked >Кол-во туристов</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="tourists" checked >Имена туристов</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="additional_services" checked >Доп услуги</label>
    <label><input type="checkbox" class="column-checkbox-input-show" data-column-id="request_note" checked >Примечание к заявке</label>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'summary' => "Показано 50 записей на странице.",
    'columns' => [
        [
            'attribute' => 'id',
            'label' => 'Номер заказа',
            'headerOptions' => ['class' => 'id-header-column'],
            'filterOptions' => ['class' => 'id-filter-column'],
            'contentOptions' => ['class' => 'id-content-column'],
        ],
        [
            'attribute' => 'created_date',
            'format' => 'raw',
            'headerOptions' => ['class' => 'created_date-header-column'],
            'filterOptions' => ['class' => 'created_date-filter-column'],
            'contentOptions' => ['class' => 'created_date-content-column'],
            'filter' => DatePicker::widget([
                'model' => $searchModel,
                'attribute' => 'created_date',
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd.mm.yyyy'
                ],
                'options' => [
                    'autocomplete' => 'off',
                ],
            ]),
            'value' => function ($model) {
                $date = Yii::$app->formatter->asDate($model['created_date'], 'php:d.m.Y');
                $time = Yii::$app->formatter->asTime($model['created_date'], 'php:H:i');
                return $date . " ($time)";
            }
        ],
        [
            'attribute' => 'type',
            'filter' => $searchModel->getTypeList(),
            'headerOptions' => ['class' => 'type-header-column'],
            'filterOptions' => ['class' => 'type-filter-column'],
            'contentOptions' => ['class' => 'type-content-column'],
            'value' => function ($model) {
                return $model['type'];
            }
        ],
        [
            'attribute' => 'type_account',
            'label' => 'Заказчик',
            'headerOptions' => ['class' => 'type_account-header-column'],
            'filterOptions' => ['class' => 'type_account-filter-column'],
            'contentOptions' => ['class' => 'type_account-content-column'],
        ],
        [
            'attribute' => 'fio',
            'label' => 'Менеджер',
            'headerOptions' => ['class' => 'fio-header-column'],
            'filterOptions' => ['class' => 'fio-filter-column'],
            'contentOptions' => ['class' => 'fio-content-column'],
        ],
        [
            'attribute' => 'email',
            'label' => 'E-Mail заказчика',
            'headerOptions' => ['class' => 'email-header-column'],
            'filterOptions' => ['class' => 'email-filter-column'],
            'contentOptions' => ['class' => 'email-content-column'],
        ],
        [
            'attribute' => 'phone',
            'label' => 'Номер заказчика',
            'headerOptions' => ['class' => 'phone-header-column'],
            'filterOptions' => ['class' => 'phone-filter-column'],
            'contentOptions' => ['class' => 'phone-content-column'],
        ],
        [
            'attribute' => 'date',
            'label' => 'Дата тура',
            'format' => 'raw',
            'headerOptions' => ['class' => 'date-header-column'],
            'filterOptions' => ['class' => 'date-filter-column'],
            'contentOptions' => ['class' => 'date-content-column'],
            'filter' => DatePicker::widget([
                'model' => $searchModel,
                'attribute' => 'date',
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd.mm.yyyy'
                ],
                'options' => [
                    'autocomplete' => 'off',
                ],
            ]),
            'value' => function ($model) {
                return $model['date'];
            }
        ],
        [
            'attribute' => 'status',
            'headerOptions' => ['class' => 'status-header-column'],
            'filterOptions' => ['class' => 'status-filter-column'],
            'contentOptions' => ['class' => 'status-content-column', 'style' => 'display: flex; justify-content: center;'],
            'value' => function ($model) {
                $statusText = $model['status']['label'];

                switch ($model['status']['key']) {
                    case 0 :
                        return "<p style='color: #fff;background: #ff0000;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    case 1:
                        return "<p style='color: #fff;background: #ff7500;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    case 2:
                        return "<p style='color: #fff;background: #0000e8;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    case 3:
                        return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    case 4:
                        return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    case 5:
                        return "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    case 6:
                        return "<p style='color: #fff;background: #c89d0c;border-radius: 25px;padding: 5px 10px;white-space: nowrap;'>$statusText</p>";
                    default:
                        return "<p>$statusText</p>";
                }
            },
            'format' => 'raw',
        ],
        [
            'attribute' => 'order_comment',
            'format' => 'raw',
            'contentOptions' => ['class' => 'order-report-td', 'style' => 'cursor: pointer'],
            'value' => function($model) {
                $value = $model['order_comment'] ?? null;

                return '<span style="width:175px; display: block">' . $value . '</span>'
                    . '<textarea type="text" class="order-report-input form-control" data-type="' . $model['typeKey'] . '" data-id="' . $model['id'] . '" style="display:none; width:175px;">' . $value .'</textarea>';
            },
        ],
        [
            'attribute' => 'price_old',
            'label' => 'Цена клиента',
            'headerOptions' => ['class' => 'price_old-header-column'],
            'filterOptions' => ['class' => 'price_old-filter-column'],
            'contentOptions' => ['class' => 'price_old-content-column'],
        ],
        [
            'attribute' => 'price',
            'label' => 'К оплате партнера',
            'headerOptions' => ['class' => 'price-header-column'],
            'filterOptions' => ['class' => 'price-filter-column'],
            'contentOptions' => ['class' => 'price-content-column'],
        ],
        [
            'attribute' => 'agent_commission',
            'headerOptions' => ['class' => 'agent_commission-header-column'],
            'filterOptions' => ['class' => 'agent_commission-filter-column'],
            'contentOptions' => ['class' => 'agent_commission-content-column'],
        ],
        [
            'attribute' => 'tour_city',
            'headerOptions' => ['class' => 'tour_city-header-column'],
            'filterOptions' => ['class' => 'tour_city-filter-column'],
            'contentOptions' => ['class' => 'tour_city-content-column'],
        ],
        [
            'attribute' => 'type_placement',
            'headerOptions' => ['class' => 'type_placement-header-column'],
            'filterOptions' => ['class' => 'type_placement-filter-column'],
            'contentOptions' => ['class' => 'type_placement-content-column'],
        ],
        [
            'attribute' => 'type_food',
            'headerOptions' => ['class' => 'type_food-header-column'],
            'filterOptions' => ['class' => 'type_food-filter-column'],
            'contentOptions' => ['class' => 'type_food-content-column'],
        ],
        [
            'attribute' => 'guide',
            'headerOptions' => ['class' => 'guide-header-column'],
            'filterOptions' => ['class' => 'guide-filter-column'],
            'contentOptions' => ['class' => 'guide-content-column'],
        ],
        [
            'attribute' => 'hotel',
            'headerOptions' => ['class' => 'hotel-header-column'],
            'filterOptions' => ['class' => 'hotel-filter-column'],
            'contentOptions' => ['class' => 'hotel-content-column'],
        ],
        [
            'attribute' => 'avia_company',
            'headerOptions' => ['class' => 'avia_company-header-column'],
            'filterOptions' => ['class' => 'avia_company-filter-column'],
            'contentOptions' => ['class' => 'avia_company-content-column'],
        ],
        [
            'attribute' => 'type_visa',
            'headerOptions' => ['class' => 'type_visa-header-column'],
            'filterOptions' => ['class' => 'type_visa-filter-column'],
            'contentOptions' => ['class' => 'type_visa-content-column'],
        ],
        [
            'attribute' => 'tourist_count',
            'label' => 'Кол-во туристов',
            'headerOptions' => ['class' => 'tourist_count-header-column'],
            'filterOptions' => ['class' => 'tourist_count-filter-column'],
            'contentOptions' => ['class' => 'tourist_count-content-column'],
        ],
        [
            'attribute' => 'tourists',
            'label' => 'Имена туристов',
            'headerOptions' => ['class' => 'tourists-header-column'],
            'filterOptions' => ['class' => 'tourists-filter-column'],
            'contentOptions' => ['class' => 'tourists-content-column'],
            'value' => function ($model) {
                $names = [];

                if (is_array($model['tourists'])) {
                    foreach ($model['tourists'] as $tourist) {
                        $fullName = $tourist['last_name'] . ' ' . $tourist['first_name'];
                        $names[] = $fullName;
                    }
                } else {
                    $names[] = $model['tourists'];
                }

                return implode(', ', $names);
            }
        ],
        [
            'attribute' => 'additional_services',
            'headerOptions' => ['class' => 'additional_services-header-column'],
            'filterOptions' => ['class' => 'additional_services-filter-column'],
            'contentOptions' => ['class' => 'additional_services-content-column'],
        ],
        [
            'attribute' => 'request_note',
            'headerOptions' => ['class' => 'request_note-header-column'],
            'filterOptions' => ['class' => 'request_note-filter-column'],
            'contentOptions' => ['class' => 'request_note-content-column'],
        ],
        [
            'attribute' => 'voucher',
            'format' => 'raw',
            'headerOptions' => ['class' => 'voucher-header-column'],
            'filterOptions' => ['class' => 'voucher-filter-column'],
            'contentOptions' => ['class' => 'voucher-content-column'],
        ],
        [
            'label' => 'Действия',
            'format' => 'raw',
            'value' => function ($model) {
                if ($model['typeKey'] === 'tour') {
                    return '                        
                        <a href="/order/view?id='.$model['id'].'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                
                    ';
                } elseif ($model['typeKey'] === 'transfer') {
                    return '                        
                        <a href="/transfer/order/view?id='.$model['id'].'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                
                    ';
                } elseif ($model['typeKey'] === 'visa') {
                    return '                        
                        <a href="/visa/order/view?id='.$model['id'].'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                
                    ';
                } elseif ($model['typeKey'] === 'hotel') {
                    return '                        
                        <a href="/hotel/order/view?id='.$model['id'].'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                
                    ';
                } elseif ($model['typeKey'] === 'avia') {
                    return '                        
                        <a href="/avia/order/view?id='.$model['id'].'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><button>Перейти</button></a>                
                    ';
                }

                return $model->typeKey;
            }
        ],
    ],
]);

$dateStart = Yii::$app->request->get('ReportOrderSearch')['date_start'] ?? date('d.m.Y');
$dateEnd = Yii::$app->request->get('ReportOrderSearch')['date_end'] ?? date('d.m.Y');
$autoUpdateInput = !empty(Yii::$app->request->get('ReportOrderSearch')['date_start']) ? true : '';

$script = <<< JS
$(document).ready(function() {
    let dateStart = "$dateStart";
    let dateEnd = "$dateEnd";
    let autoUpdateInput = "$autoUpdateInput";
    
    // Восстановление состояния из localStorage при загрузке страницы
    $('.column-checkbox-input-show').each(function() {
        let columnHeader = $(this).data('column-id') + '-header-column';
        let columnContent = $(this).data('column-id') + '-content-column';
        let filterContent = $(this).data('column-id') + '-filter-column';
        let savedState = localStorage.getItem(columnHeader); 
        let isVisible = savedState === null ? $(this).prop('checked') : savedState === 'true';

        $(this).prop('checked', isVisible);
        $('.' + columnHeader).toggle(isVisible);
        $('.' + columnContent).toggle(isVisible);
        $('.' + filterContent).toggle(isVisible);
    });

    // Обработчик клика для сохранения состояния
    $('.column-checkbox-input-show').on('click', function() {
        let columnHeader = $(this).data('column-id') + '-header-column';
        let columnContent = $(this).data('column-id') + '-content-column';
        let filterContent = $(this).data('column-id') + '-filter-column';
        let isChecked = $(this).prop('checked');

        $('.' + columnHeader).toggle(isChecked);
        $('.' + columnContent).toggle(isChecked);
        $('.' + filterContent).toggle(isChecked);

        localStorage.setItem(columnHeader, isChecked); 
    });

    // Управление видимостью блока фильтров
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
    
    // Data range           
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


    // Обработчик клика по span
    $('td.order-report-td').on('click', function() {
        var td = $(this);
        var field = td.find('textarea');
        
        // Скрываем span и показываем input
        td.find('span').hide();
        field.show().focus();
    });

    // Обработчик, чтобы вернуть field обратно в span, например, при потере фокуса
    $('.order-report-input').on('blur', function() {
        var field = $(this);
        var span = field.siblings('span');
        var value = field.val();
        var orderId = field.data('id');
        var type = field.data('type');
        
        
        field.hide();
        span.show();
        
        // AJAX запрос
        $.ajax({
            url: '/dashboard/report/add/',  
            type: 'POST',
            data: {
                id: orderId,
                value: value,
                type: type,
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    span.text(value);
                } else {
                    field.val(span.html());
                }
            },
            error: function() {
                field.val(span.html());
            }
        });        
    });
});
JS;
$this->registerJs($script, View::POS_READY);
?>

<style>
    #show-filters, #hide-filters {
        margin-bottom: 25px;
        margin-left: 15px;
    }
    .filter-row {
        display: none; /* Скрытие по умолчанию */
        background-color: #f9f9f9; /* Светлый фон для блока фильтров */
        padding: 10px; /* Паддинг для внутреннего отступа */
        border: 1px solid #ccc; /* Граница вокруг блока */
        border-radius: 5px; /* Скругление углов */
        margin-top: 10px; /* Отступ сверху */
        margin-bottom: 25px; /* Отступ снизу */
    }

    .filter-row label {
        margin-right: 20px; /* Отступ между элементами */
        font-size: 14px; /* Размер шрифта меток */
        color: #333; /* Цвет текста меток */
    }

    .filter-row input[type="checkbox"] {
        margin-right: 5px; /* Отступ перед чекбоксом */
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
        overflow-x: scroll;
    }
</style>
