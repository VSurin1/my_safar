<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use common\models\Reviews;
use kartik\rating\StarRating;
use yii\widgets\ActiveForm;
use common\models\Options;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\Reviews */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $form yii\widgets\ActiveForm */
/* @var $modelOptions Options */

$this->title = 'Отзывы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reviews-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Yii::$app->formatter->asCurrency($searchModel->amountBonus, 'USD'); ?>
        <?= Html::button('Указать сумму бонуса', [
            'class' => 'btn btn-success',
            'style' => 'margin-left: 15px',
            'data-toggle' => 'modal',
            'data-target' => '#modal-sm',
        ]) ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function (Reviews $model) {
                    return $model->user->userDetail->full_name;
                },
            ],
            [
                'attribute' => 'rate',
                'format' => 'raw',
                'value' => function ($model) {
                    return StarRating::widget(['name' => 'rating_' . $model->id,
                        'value' => $model->rate,
                        'pluginOptions' => [
                            'theme' => 'krajee-svg',
                            'readonly' => true,
                            'showClear' => false,
                            'showCaption' => false,
                        ],
                    ]);
                },

            ],
            'desc:raw',
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

    <div class="modal fade" id="modal-sm" style="display: none;" aria-hidden="true">
        <?php $form = ActiveForm::begin(); ?>
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-title"><b>Указать сумму бонуса</b></span>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?= $form->field($modelOptions, 'value')->textInput(['type' => 'number', 'maxlength' => true])->label('Сумма') ?>
                    <?= $form->field($modelOptions, 'name')->hiddenInput(['value' => $searchModel::OPTION_NAME_BONUS_AMOUNT])->label(false) ?>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
