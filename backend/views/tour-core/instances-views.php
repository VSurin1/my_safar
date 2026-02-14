<?php

use common\models\Tour;
use kartik\grid\GridView;
use kartik\grid\ActionColumn;

/* @var $searchModel backend\models\search\Tour */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>

<h3>Даты тура</h3>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'pjax' => true,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'id',
        'start_date:date',
        [
            'attribute' => 'status',
            'format' => 'raw',
            'filter' => Tour::getStatuses(),
            'filterType' => GridView::FILTER_SELECT2,
            'filterWidgetOptions' => [
                'theme' => kartik\select2\Select2::THEME_DEFAULT,
                'options' => ['prompt' => ''],
                'pluginOptions' => ['allowClear' => true],
                'hideSearch' => true,
            ],
            'value' => function (Tour $model) {
                $status = $model->status();

                if ($status === $model::STATUS_DISABLED) {
                    return "<span style='color: red'>".Tour::getStatuses()[Tour::STATUS_DISABLED]."</span>";
                }

                return Tour::getStatuses()[$status];
            },
        ],
        'number_of_seats',
        [
            'label' => 'Действия',
            'format' => 'raw',
            'visible' => (Yii::$app->controller->action->id === 'update'),
            'value' => function (Tour $model) {
                return '
                    <a href="/tour-instance/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0"><span class="glyphicon glyphicon-eye-open" aria-hidden="false"></span></a>
                    <a href="/tour-instance/update?id='.$model->id.'" title="Изменить" aria-label="Изменить" data-pjax="0"><span class="glyphicon glyphicon-pencil" aria-hidden="false"></span></a>
                    <a href="/tour-instance/delete?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-method="post" data-confirm="Вы действительно хотите удалить данную запись?"><span class="glyphicon glyphicon-trash" aria-hidden="false"></span></a>
                    <a href="/tour-instance/copy?id='.$model->id.'" class="tour-date-copy-btn" title="Копировать" aria-label="Копировать" data-pjax="0" data-confirm="Вы уверены, что хотите скопировать этот элемент?" data-method="post"><svg aria-hidden="false" style="position: relative; top: 3px; left: 5px;" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" height="19" width="19"><path fill="#337ab7" d="M128 320v576h576V320H128zm-32-64h640a32 32 0 0 1 32 32v640a32 32 0 0 1-32 32H96a32 32 0 0 1-32-32V288a32 32 0 0 1 32-32zM960 96v704a32 32 0 0 1-32 32h-96v-64h64V128H384v64h-64V96a32 32 0 0 1 32-32h576a32 32 0 0 1 32 32zM256 672h320v64H256v-64zm0-192h320v64H256v-64z" id="mainIconPathAttribute"></path></svg></a>
                ';
            }
        ],
    ],
]); ?>

<?php
$this->registerJs("
    $(document).on('click', '.tour-date-copy-btn', function (e) {
        e.preventDefault();

        var \$this = $(this);
        var message = \$this.data('confirm');

        if (confirm(message)) {
            $.post(\$this.attr('href'));
        }
    });
");
?>