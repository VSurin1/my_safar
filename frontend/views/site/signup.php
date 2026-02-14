<?php

/* @var $this yii\web\View */
/* @var $model SignupUserForm */
/* @var $agentModel SignupAgentForm */

/* @var $action string 'user' or 'agent' */

use frontend\assets\SignupPageAsset;
use frontend\models\form\SignupAgentForm;
use frontend\models\form\SignupUserForm;
use yii\helpers\Html;

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;

SignupPageAsset::register($this);
?>

<section class="registration-wrapper inner-page-wrapper">
    <div class="container">
        <div class="registration-tabs">
            <ul id="reg-tabs" class="registration-tabs__switch nav nav-pills d-lg-flex d-block">
                <li class="d-block d-lg-flex<?= ($action == 'user' ? ' active' : '') ?>">
                    <a<?= ($action == 'user' ? ' class="active"' : '') ?> data-toggle="tab"
                                                                          href="#private-person" role="tab">
                        Частное лицо
                    </a>
                </li>
                <li class="d-block d-lg-flex<?= ($action == 'agent' ? ' active' : '') ?>">
                    <a<?= ($action == 'agent' ? ' class="active"' : '') ?> data-toggle="tab" href="#agency"
                                                                           role="tab">
                        Агент
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade<?= ($action == 'user' ? ' show active' : '') ?>" id="private-person">
                    <?= $this->render('_signup-private-person', ['model' => $model]) ?>
                </div>

                <div class="tab-pane fade<?= ($action == 'agent' ? ' show active' : '') ?>" id="agency">
                    <?= $this->render('_signup-agency', ['model' => $agentModel]) ?>
                </div>
                <div class="login-form__links text-right">
                    <?= Html::a('Вход', ['site/login']) ?>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="login__wrapper-blur"></div>