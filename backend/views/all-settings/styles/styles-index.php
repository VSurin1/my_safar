<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model \common\models\Colors */

$this->title = 'Стили';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-styles-index">

    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin([
        'id' => 'pages-content',
        'action' => ['/all-settings/styles-content']
    ]); ?>

    <h5 style="color: red;"><b>Чтобы стили заработали для вашего сайта, необходимо очистить кеш браузера!</b></h5>

    <div class="panel panel-default">
        <div class="panel-body">
            <?= $form->field($model, 'first_highlighted_color')->input('color') ?>

            <p>*Пометка: это основной цвет, который используется для кнопок и многих цветных элементов</p>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?= $form->field($model, 'second_highlighted_color')->input('color') ?>

            <p>*Пометка: это цвет, который используется для фона кнопки связи и кнопки воспроизведения видео</p>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?= $form->field($model, 'first_title_in_main_page_color')->input('color') ?>

            <p>*Пометка: это цвет для самого первого заголовка над формой на главной странице</p>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?= $form->field($model, 'title_color')->input('color') ?>

            <p>*Пометка: это цвет, который используется для всех заголовков</p>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?= $form->field($model, 'svg_color')->input('color') ?>

            <p>*Пометка: это цвет, который используется для всех svg картинок</p>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<style>
    #pages-content input[type='color'] {
        width: 50px;
        padding: 5px;
    }
</style>