<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $searchModel backend\models\search\Tour */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreGallery common\models\tour\TourCoreGallery[] */
/* @var $tourCoreServices common\models\tour\TourCoreServices[] */
/* @var $tourCoreMark common\models\tour\TourCoreMark[] */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
/* @var $tourNight common\models\tour\TourNight[] */
/* @var $tourCoreTypeRooms common\models\TourCoreTypeRooms[]; */
/* @var $additionalServiceSearchModel common\models\service\search\AdditionalServiceSearch */
/* @var $additionalServiceDataProvider yii\data\ActiveDataProvider */

$this->title = 'Редактирование тура: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Туры', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>

<div class="tour-core-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
        'model', 'modelTourHotels', 'tourCoreVoucherInfo', 'tourCoreProgram', 'tourCoreGallery', 'tourCoreServices',
        'tourCoreCountryFrom', 'tourCoreCountryTo', 'tourCoreCityFrom', 'tourCoreCityTo', 'tourNight', 'tourCoreTypeRooms', 'tourCoreMark',
        'additionalServiceSearchModel', 'additionalServiceDataProvider'
    )) ?>

    <p>
        <?= Html::a('Добавить дату тура', ['tour-instance/create', 'coreId' => $model->id], ['class' => 'btn btn-success']) ?>
    </p>

    <?= $this->render('instances-views', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]); ?>
</div>
