<?php
/* @var $this yii\web\View */
/* @var $model common\models\TourCore */
/* @var $modelTourHotels common\models\TourHotel[] */
/* @var $tourCoreVoucherInfo common\models\tour\TourCoreVoucherInfo[] */
/* @var $tourCoreProgram common\models\tour\TourCoreProgram[] */
/* @var $tourCoreGallery common\models\tour\TourCoreGallery[] */
/* @var $tourCoreServices common\models\tour\TourCoreServices[] */
/* @var $tourCoreMark common\models\tour\TourCoreMark[] */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryFrom common\models\tour\TourCoreCountryFrom[] */
/* @var $tourCoreCountryTo common\models\tour\TourCoreCountryTo[] */
/* @var $tourCoreCityFrom common\models\tour\TourCoreCityFrom[] */
/* @var $tourCoreCityTo common\models\tour\TourCoreCityTo[] */
/* @var $tourNight common\models\tour\TourNight[] */
/* @var $additionalServiceSearchModel common\models\service\search\AdditionalServiceSearch */
/* @var $additionalServiceDataProvider yii\data\ActiveDataProvider */

use yii\helpers\Html;

$this->title = 'Добавление тура';
$this->params['breadcrumbs'][] = ['label' => 'Туры', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact(
    'model', 'modelTourHotels', 'tourCoreVoucherInfo', 'tourCoreProgram', 'tourCoreGallery', 'tourCoreServices',
        'tourCoreCountryFrom', 'tourCoreCountryTo', 'tourCoreCityFrom', 'tourCoreCityTo', 'tourNight', 'tourCoreTypeRooms', 'tourCoreMark',
        'additionalServiceSearchModel', 'additionalServiceDataProvider'
    )) ?>

</div>
