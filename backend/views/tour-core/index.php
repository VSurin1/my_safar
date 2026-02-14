<?php

use common\models\TourCore;
use common\models\Tour;
use kartik\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;


/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\TourCore */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $modelImportForm backend\models\form\tour\ImportForm */

\backend\assets\ToursAsset::register($this);

$this->title = 'Туры';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить тур', ['create'], ['class' => 'btn btn-success']) ?>

        <?= Html::button('Импорт туров', ['class' => 'btn btn-primary tour-excel-click-import-field']) ?>
        <?php $form = ActiveForm::begin(['action' => ['tour/import/main'], 'options' => ['class' => 'tour-excel-import-form']]) ?>
        <?= $form->field($modelImportForm, 'excelFile')
            ->fileInput(['class' => 'tour-excel-import-field', 'onchange' => 'this.form.submit()'])
            ->label(false) ?>
        <?php ActiveForm::end() ?>
    </p>
    <?php
        echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'rowOptions' => function () {
            return ['style' => 'background-color: #f9f9f9'];
        },
        'columns' => [
            ['class' => 'yii\grid\CheckboxColumn'],
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width:10%'],
            ],
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    return $model->title;
                },
                'headerOptions' => ['style' => 'width:30%'],
            ],
            [
                'label' => 'Перелет',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    return $model->getStatusTourFlight()[$model->is_flight];
                },
                'headerOptions' => ['style' => 'width:12%'],
            ],
            [
                'label' => 'Город',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    $cities = [];

                    foreach ($model->tourCoreCityFrom as $cityItem) {
                        $cityTitle = $cityItem->city->title;
                        $cities[] = $cityTitle;
                    }

                    return implode(', ', $cities);
                },
                'headerOptions' => ['style' => 'width:13%'],
            ],
            [
                'attribute' => 'status',
                'filter' => TourCore::getStatuses(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                    'hideSearch' => true,
                ],
                'value' => function (TourCore $model) {
                    return TourCore::getStatuses()[$model->status];
                },
                'headerOptions' => ['style' => 'width:15%'],
            ],
            [
                'label' => 'Даты',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    $dateTours = Tour::find()
                    ->where(['tour_core_id' => $model->id])
                    ->andWhere(['>=', 'start_date', date('Y-m-d')])
                    ->andWhere(['is_deleted' => null])
                    ->all();
                    
                    $dates = [];
                    foreach ($dateTours as $dateTour) {
                        $startDateTour = new \DateTime($dateTour->start_date);
                        $formattedDateTour = $startDateTour->format('d.m.y');
                        $dates[] = $formattedDateTour;
                    }
                    
                    return '<p class="list-tour-dates">' . implode(', ', $dates) . '</p>';
                },
                'headerOptions' => ['style' => 'width:25%'],
            ],
            [
                'label' => 'Действия',
                'format' => 'raw',
                'value' => function (TourCore $model) {
                    return '
                        <a href="/tour-core/view?id='.$model->id.'" title="Просмотр" aria-label="Просмотр" data-pjax="0" style="margin-right: 8px;"><button>Посмотреть</button></a>
                        <a href="/tour-core/update?id='.$model->id.'" title="Редактировать" aria-label="Редактировать" data-pjax="0" style="margin-right: 5px;"><svg aria-hidden="false" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:1em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M498 142l-46 46c-5 5-13 5-17 0L324 77c-5-5-5-12 0-17l46-46c19-19 49-19 68 0l60 60c19 19 19 49 0 68zm-214-42L22 362 0 484c-3 16 12 30 28 28l122-22 262-262c5-5 5-13 0-17L301 100c-4-5-12-5-17 0zM124 340c-5-6-5-14 0-20l154-154c6-5 14-5 20 0s5 14 0 20L144 340c-6 5-14 5-20 0zm-36 84h48v36l-64 12-32-31 12-65h36v48z"></path></svg></a>
                        <a href="/tour-core/delete?id='.$model->id.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post"><svg aria-hidden="false" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:.875em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M32 464a48 48 0 0048 48h288a48 48 0 0048-48V128H32zm272-256a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zM432 32H312l-9-19a24 24 0 00-22-13H167a24 24 0 00-22 13l-9 19H16A16 16 0 000 48v32a16 16 0 0016 16h416a16 16 0 0016-16V48a16 16 0 00-16-16z"></path></svg></a>
                        <a href="/tour-core/copy?id='.$model->id.'" class="tour-copy-btn" title="Копировать" aria-label="Копировать" data-pjax="0" data-confirm="Вы уверены, что хотите скопировать этот элемент?" data-method="post"><svg aria-hidden="false" style="position: relative; top: 3px; left: 5px;" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" id="IconChangeColor" height="19" width="19"><path fill="#337ab7" d="M128 320v576h576V320H128zm-32-64h640a32 32 0 0 1 32 32v640a32 32 0 0 1-32 32H96a32 32 0 0 1-32-32V288a32 32 0 0 1 32-32zM960 96v704a32 32 0 0 1-32 32h-96v-64h64V128H384v64h-64V96a32 32 0 0 1 32-32h576a32 32 0 0 1 32 32zM256 672h320v64H256v-64zm0-192h320v64H256v-64z" id="mainIconPathAttribute"></path></svg></a>
                    ';
                }
            ],
        ],
    ]);

    ActiveForm::begin(['action' => ['tour-core/delete-select-tour/']]);
    echo Html::submitButton('Удалить выбранные туры', ['class' => 'btn btn-danger', 'id' => 'delete-select-tour']);
    ActiveForm::end();
    ?>

</div>

<?php
$this->registerJs("
    $(document).on('click', '.tour-copy-btn', function (e) {
        e.preventDefault();

        var \$this = $(this);
        var message = \$this.data('confirm');

        if (confirm(message)) {
            $.post(\$this.attr('href'));
        }
    });
");
?>