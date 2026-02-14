<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ArrayDataProvider;
use mihaildev\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model common\models\translate\Translations */
/* @var $translationDataProvider ArrayDataProvider */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="translations-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'object_id')->textInput(['readonly' => true]) ?>

    <?= $form->field($model, 'table')->textInput(['maxlength' => true, 'readonly' => true]) ?>

    <?= $form->field($model, 'column')->textInput(['maxlength' => true, 'readonly' => true]) ?>

    <?= $form->field($model, 'value')->widget(CKEditor::class, [
        'editorOptions' => [
            'preset' => 'custom',
            'toolbarGroups' => [
                ['name' => 'clipboard', 'groups' => ['mode','undo']],
                ['name' => 'paragraph', 'groups' => ['templates', 'list', 'indent', 'align']],
                ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup']],
                ['name' => 'links', 'source'],
                ['name' => 'others'],
            ],
            'removeButtons' => 'Source,Copy,Cut,Paste,PasteText,PasteFromWord,Smiley,Iframe,Anchor',
            'enterMode' => 2,
            'forceEnterMode' => false
        ]
    ]) ?>

    <?php if ($model->lang->code !== 'ru') { ?>
        <div class="form-group">
            <?= Html::submitButton('Редактировать', ['class' => 'btn btn-success']) ?>
        </div>
    <?php } ?>

    <?php ActiveForm::end(); ?>


    <br>
    <br>
    <br>
    <?= GridView::widget([
        'dataProvider' => $translationDataProvider,
        'columns' => [
            'id',
            'lang.title',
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
                    'update' => function ($url, $model, $key) {
                        return Html::a('<span class="glyphicon glyphicon-edit"></span>', ['update', 'id' => $model->id], [
                            'title' => 'Редактировать',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

    <?= Html::a('Добавить переводы', ['add-translate', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    <?= Html::a('Дублировать оригинал', ['duplicate', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    <?= Html::a('Перевести все', ['all-translate', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
</div>
