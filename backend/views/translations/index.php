<?php

use yii\helpers\Html;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\translate\search\TranslateSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $languageList array */

$this->title = 'Переводы';
$this->params['breadcrumbs'][] = ['label' => 'Переводы', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Список';
?>
<div class="translations-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'id',
            [
                'label' => 'Язык',
                'attribute' => 'lang_id',
                'value' => function ($model) {
                    return $model->lang->title ?? null;
                },
                'filter' => $languageList,
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
            ],
            'object_id',
            'table',
            'column',
            [
                'attribute' => 'value',
                'format' => 'html',
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {translate}',
                'buttons' => [
                    'translate' => function ($url, $model) {
                        if ($model->lang->code === 'ru') {
                            return null;
                        }

                        return Html::a('<span class="glyphicon glyphicon-globe"></span>', ['translate', 'id' => $model->id], [
                            'title' => 'Перевести',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

</div>
