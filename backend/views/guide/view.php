<?php

use common\models\Tour;
use common\models\TourCore;
use common\models\TourCoreHotel;
use common\models\TourCoreTransferRoute;
use kartik\grid\ActionColumn;
use kartik\grid\GridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $form kartik\form\ActiveForm */
/* @var $model \common\models\guide\Guide */
/* @var $modelGuideItems \common\models\guide\GuideItem */

$this->title = $model->leader_group;
$this->params['breadcrumbs'][] = ['label' => 'Гиды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tour-core-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Основная информация</div>
                <?= DetailView::widget([
                    'model' => $model,
                    'options' => ['class' => 'table table-striped table-bordered detail-view panel-body'],
                    'attributes' => [
                        'id',
                        'leader_group',
                        'leader_group_work_experience',
                        'statusLabel',
                        'verifiedLabel'
                    ],
                ]) ?>
            </div>
        </div>

    </div>

</div>
