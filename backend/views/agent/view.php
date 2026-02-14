<?php

use common\models\agent\AgentBonus;
use common\models\User;
use common\models\agent\AgentBonusForAviaCompany;
use common\models\RBAC;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model User */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $form yii\widgets\ActiveForm */
/* @var $tourAgentBonus AgentBonus */
/* @var $aviaAgentBonus AgentBonus */
/* @var $transferAgentBonus AgentBonus */
/* @var $visaAgentBonus AgentBonus */
/* @var $agentBonusForAviaCompany AgentBonusForAviaCompany[] */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Агенты', 'url' => ['bonus']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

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
        <div class="panel-heading">Бонус агента</div>
        <div class="agent-bonus-tab">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item active">
                    <a class="nav-link active" data-toggle="tab" href="#link-tour-bonus" role="tab">Тур</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link-transfer-bonus" role="tab">Трансфер</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link-visa-bonus" role="tab">Виза</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#link-avia-bonus" role="tab">Авиабилеты</a>
                </li>
            </ul>

            <?php $form = ActiveForm::begin(['id' => 'agent-bonus-form']); ?>
                <div class="tab-content mt-3 mb-5">
                    <!-- Бонус за тур -->
                    <?= $this->render('forms/_tour-bonus', ['form' => $form, 'tourAgentBonus' => $tourAgentBonus]) ?>

                    <!-- Бонус за трансфер -->
                    <?= $this->render('forms/_transfer-bonus', ['form' => $form, 'transferAgentBonus' => $transferAgentBonus]) ?>

                    <!-- Бонус за визу -->
                    <?= $this->render('forms/_visa-bonus', ['form' => $form, 'visaAgentBonus' => $visaAgentBonus]) ?>

                    <!-- Бонус за авиабилеты -->
                    <?= $this->render('forms/_avia-bonus', ['form' => $form, 'aviaAgentBonus' => $aviaAgentBonus, 'agentBonusForAviaCompany' => $agentBonusForAviaCompany]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<style>
    #agent-bonus-form .btn-success {
        margin-left: 10px;
    }
    #link-visa-bonus .control-label,
    #link-transfer-bonus .control-label,
    #link-tour-bonus .control-label {
        display: none;
    }
</style>