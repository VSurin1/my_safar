<?php

use yii\web\View;
use yii\widgets\ListView;
use partners\frontend\models\search\TourSearch;

/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel TourSearch */
/* @var $linkImageDir string */
/* @var $this View */
/* @var $allTemperatureMekka array */
/* @var $allTemperatureMedina array */
?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'viewParams' => ['linkImageDir' => $linkImageDir, 'searchModel' => $searchModel, 'allTemperatureMekka' => $allTemperatureMekka, 'allTemperatureMedina' => $allTemperatureMedina,],
    'itemView' => '_tour',
    'itemOptions' => [
        'class' => 'col-12',
    ],
    'options' => [
        'class' => 'g-4 mt-0',
        'id' => '',
    ],
    'summary' => false,
    'summaryOptions' => [
        'class' => 'd-none'
    ],
    'pager' => [
        'firstPageLabel' => false,
        'lastPageLabel' => false,
        'nextPageLabel' => '>',
        'prevPageLabel' => '<',
        'maxButtonCount' => 5,

        // Customize options for pager container tag
        'options' => [
            'class' => 'pagination gap-3 justify-content-center col-12'
        ],

        // Customize CSS class for pager link
        'linkOptions' => [
            'class' => 'page-link p-0 w-10 h-10 d-grid place-content-center lh-1 rounded-circle border border-primary-300 clr-primary-300',
        ],
        'disabledListItemSubTagOptions' => [
            'class' => 'page-link p-0 w-10 h-10 d-grid place-content-center lh-1 rounded-circle border border-primary-300 clr-primary-300 ',
        ],
        'activePageCssClass' => 'page-item active',
        'disabledPageCssClass' => 'page-item disabled',

        // Customize CSS class for navigating link
        'prevPageCssClass' => 'page-item',
        'nextPageCssClass' => 'page-item',
        'firstPageCssClass' => 'page-item',
        'lastPageCssClass' => 'page-item',
    ],
]); ?>