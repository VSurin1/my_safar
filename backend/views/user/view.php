<?php

use common\models\RBAC;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\User;
use yii\grid\GridView;
use common\models\UserTransaction;

/* @var $this yii\web\View */
/* @var $model User */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $form yii\widgets\ActiveForm */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a('Добавить документы', ['userDocs/user-docs', 'user_id' => $model->id], ['class' => 'btn btn-success']) ?>

    <p>
        <?php
        if ($model->status === User::STATUS_ACTIVE && yii::$app->user->can(RBAC::PERMISSION_BAN, ['targetUser' => $model])) {
            echo Html::a('<span class="fa fa-lock"></span> Заблокировать', ['user/ban', 'id' => $model->id], ['class' => 'btn btn-danger', 'title' => 'Заблокировать', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите заблокировать этого пользователя?']);
        }
        ?>

        <?php
        if ($model->status === User::STATUS_DELETED && yii::$app->user->can(RBAC::PERMISSION_BAN, ['targetUser' => $model])) {
            echo Html::a('<span class="fa fa-unlock"></span> Разблокировать', ['user/unban', 'id' => $model->id], ['class' => 'btn btn-primary', 'title' => 'Разблокировать', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите разблокировать этого пользователя?']);
        }
        ?>

        <?php
        if ($model->status === User::STATUS_WAITING_ACTIVATION && yii::$app->user->can(RBAC::PERMISSION_MANAGE_USER)) {
            echo Html::a('<span class="fa fa-check"></span> Активировать', ['user/confirm', 'id' => $model->id], ['class' => 'btn btn-success', 'title' => 'Активировать', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите активировать этого пользователя?']);
        }
        ?>

        <?php
        if ($model->status === User::STATUS_ACTIVE && $model->isUser() && yii::$app->user->can(RBAC::PERMISSION_MANAGE_MANAGER)) {
            echo Html::a('<span class="fa fa-legal"></span> Назначить менеджером', ['user/make-manager', 'id' => $model->id], ['class' => 'btn btn-primary', 'title' => 'Назначить менеджером', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить менеджером этого пользователя?']);
        }
        ?>

        <?php
        if ($model->status === User::STATUS_ACTIVE && $model->isUser() && yii::$app->user->can(RBAC::PERMISSION_MANAGE_ADMIN)) {
            echo Html::a('<span class="fa fa-legal"></span> Назначить администратором', ['user/make-admin', 'id' => $model->id], ['class' => 'btn btn-primary', 'title' => 'Назначить администратором', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить администратором этого пользователя?']);
        }
        ?>

        <?php
        if ($model->status === User::STATUS_ACTIVE && $model->isUser() && yii::$app->user->can(RBAC::PERMISSION_MANAGE_USER)) {
            echo Html::a('<span class="fa fa-legal"></span> Назначить копирайтером', ['user/make-writer', 'id' => $model->id], ['class' => 'btn btn-primary', 'title' => 'Назначить копирайтером', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить копирайтером этого пользователя?']);
        }
        ?>

        <?php
        if (($model->isManager() && yii::$app->user->can(RBAC::PERMISSION_MANAGE_MANAGER)) || ($model->isAdmin() && yii::$app->user->can(RBAC::PERMISSION_MANAGE_ADMIN))) {
            echo Html::a('<span class="fa fa-legal"></span> Назначить пользователем', ['user/make-user', 'id' => $model->id], ['class' => 'btn btn-primary', 'title' => 'Назначить пользователем', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить пользователем этого пользователя?']);
        }
        ?>
    </p>

    <div class="panel panel-default">
        <div class="panel-heading">Аккаунт</div>
        <?= $this->render('_user-view', [
            'model' => $model,
            'modelUserTransaction' => $modelUserTransaction,
        ]); ?>
    </div>

    <?php if ($model->isManager()) { ?>
        <div class="panel panel-default">
            <div class="panel-heading">Отправка сообщений на почту</div>
            <div class="panel-body">
                <?php $form = ActiveForm::begin(); ?>
                    <div class="row">
                        <div class="col-sm-3">
                            <?= $form->field($model, "send_mail_tour")->checkbox(); ?>
                        </div>
                        <div class="col-sm-3">
                            <?= $form->field($model, "send_mail_visa")->checkbox(); ?>
                        </div>
                        <div class="col-sm-3">
                            <?= $form->field($model, "send_mail_transfer")->checkbox(); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    <?php } ?>

    <div class="panel panel-default">
        <div class="panel-heading">Транзакции</div>
        <div >
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'layout' => "{items}\n{pager}",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'header' => 'Номер'],
                    [
                        'label' => 'Дата',
                        'value' => function(UserTransaction $model) {
                            return Yii::$app->formatter->asDate($model->date, 'php:d.m.Y');
                        }
                    ],
                    [
                        'label' => 'Время',
                        'value' => function(UserTransaction $model) {
                            return Yii::$app->formatter->asDate($model->date, 'php:G:i');
                        }
                    ],
                    [
                        'label' => 'ИД транзакции',
                        'value' => function(UserTransaction $model) {
                            return $model->id;
                        }
                    ],
                    [
                        'label' => 'Тип',
                        'value' => function(UserTransaction $model) {
                            return $model::getTypes()[$model->type];
                        }
                    ],
                    [
                        'label' => 'Сумма',
                        'value' => function(UserTransaction $model) {
                            return Yii::$app->formatter->asCurrency($model->amount, 'USD');
                        }
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<style>
    .pagination {
        margin-left: 10px;
    }
</style>