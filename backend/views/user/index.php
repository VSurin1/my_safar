<?php

use backend\models\AuthItem;
use common\models\RBAC;
use common\models\User as UserModel;
use kartik\grid\ActionColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use kartik\grid\GridView;
use common\models\UserTransaction;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\User */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js');
$this->registerJsFile('@web/js/tableHelper.js');
$this->registerCssFile('@web/css/table.css');

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="buttons">
        <?php echo Html::button('Удалить выбранные',array('name'=>'btndeleteall','class'=>'delete-all-button btn btn-danger float-right')); ?>
    </div

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'id' => 'user-gridview-1',
        'pjax' => true,
        'containerOptions' => [
            'style' => 'overflow: visible;'
        ],
        'columns' => [
            [
                'class' => 'yii\grid\CheckboxColumn',
                'headerOptions' => ['class' => 'checkbox-column'],
            ],
            'id',
            [
                'attribute' => 'full_name',
                'label' => 'ФИО',
                'value' => 'userDetail.fullNameWithMiddleName',
            ],
            [
                'attribute' => 'phone',
                'label' => 'Телефон',
                'value' => 'userDetail.phone',
            ],
            'email:email',
            [
                'attribute' => 'status',
                'filter' => UserModel::getStatuses(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
                'value' => function (UserModel $model) {
                    return UserModel::getStatuses()[$model->status];
                },
            ],
            [
                'attribute' => 'amount',
                'label' => 'Баланс',
                'value' => function (UserModel $model) {
                    return Yii::$app->formatter->asCurrency(UserTransaction::getBalance($model->id), 'USD');
                },
            ],
            [
                'attribute' => 'role',
                'label' => 'Роли',
                'filter' => AuthItem::getAllRoles(),
                'filterType' => GridView::FILTER_SELECT2,
                'filterWidgetOptions' => [
                    'theme' => kartik\select2\Select2::THEME_DEFAULT,
                    'options' => ['prompt' => ''],
                    'pluginOptions' => ['allowClear' => true],
                ],
                'value' => function (UserModel $model) {
                    return implode(', ', ArrayHelper::getColumn($model->roles, 'description'));
                },
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'dropdown' => true,
                'dropdownOptions' => [
                    'class' => 'pull-right dropup'
                ],
                'template' => '{view} {active-agent} {update-percent} {ban} {unban} {confirm} {make-manager} {make-admin} {make-writer} {make-top-manager} {make-accountant} {make-user} {delete}',
                'buttons' => [
                    'ban' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-lock"></span> Заблокировать', $url, ['title' => 'Заблокировать', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите заблокировать этого пользователя?']));
                    },
                    'active-agent' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-check"></span> Активировать агента', $url, ['title' => 'Активировать агента', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите активировать агента?']));
                    },
                    'unban' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-unlock"></span> Разблокировать', $url, ['title' => 'Разблокировать', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите разблокировать этого пользователя?']));
                    },
                    'confirm' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-check"></span> Активировать', $url, ['title' => 'Активировать', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите активировать этого пользователя?']));
                    },
                    'make-manager' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-legal"></span> Назначить менеджером', $url, ['title' => 'Назначить менеджером', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить менеджером этого пользователя?']));
                    },
                    'make-top-manager' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-legal"></span> Назначить старшим менеджером', $url, ['title' => 'Назначить старшим менеджером', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить старшим менеджером этого пользователя?']));
                    },
                    'make-accountant' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-legal"></span> Назначить бухгалтером', $url, ['title' => 'Назначить бухгалтером', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить бухгалтером этого пользователя?']));
                    },
                    'make-admin' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-legal"></span> Назначить администратором', $url, ['title' => 'Назначить администратором', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить администратором этого пользователя?']));
                    },
                    'make-writer' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-legal"></span> Назначить копирайторм', $url, ['title' => 'Назначить копирайторм', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить копирайторм этого пользователя?']));
                    },
                    'make-user' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-legal"></span> Назначить пользователем', $url, ['title' => 'Назначить пользователем', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите назначить пользователем этого пользователя?']));
                    },
                    'delete' => function ($url, $model) {
                        return Html::tag('li', Html::a('<span class="fa fa-trash"></span> Удалить пользователя', $url, ['title' => 'Удалить пользователя', 'data-method' => 'post', 'data-confirm' => 'Вы уверены что хотите удалить этого пользователя?']));
                    },
                ],
                'visibleButtons' => [
                    'ban' => function (UserModel $model) {
                        return $model->status === UserModel::STATUS_ACTIVE && yii::$app->user->can(RBAC::PERMISSION_BAN, ['targetUser' => $model]);
                    },
                    'unban' => function (UserModel $model) {
                        return $model->status === UserModel::STATUS_DELETED && yii::$app->user->can(RBAC::PERMISSION_BAN, ['targetUser' => $model]);
                    },
                    'confirm' => function (UserModel $model) {
                        return $model->status === UserModel::STATUS_INACTIVE && yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS);
                    },
                    'active-agent' => function (UserModel $model) {
                        return $model->status === UserModel::STATUS_WAITING_ACTIVATION && yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS);
                    },
                    'make-manager' => function (UserModel $model) {
                        return  (yii::$app->user->identity->isAdmin() || yii::$app->user->identity->isTopManager()) && !$model->isManager() && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) && yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                    'make-top-manager' => function (UserModel $model) {
                        return yii::$app->user->identity->isAdmin() && !$model->isTopManager() && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) && yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                    'make-accountant' => function (UserModel $model) {
                        return  (yii::$app->user->identity->isAdmin() || yii::$app->user->identity->isTopManager()) && !$model->isAccountant() && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) && yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                    'make-admin' => function (UserModel $model) {
                        return  yii::$app->user->identity->isAdmin() && !$model->isAdmin() && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) && yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                    'make-writer' => function (UserModel $model) {
                        return  yii::$app->user->identity->isAdmin() && !$model->isWriter() && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) && yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                    'make-user' => function (UserModel $model) {
                        return  (yii::$app->user->identity->isAdmin() || yii::$app->user->identity->isTopManager()) && !$model->isUser() && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) &&  yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                    'update-percent' => function (UserModel $model) {
                        return $model->isAgent();
                    },
                    'delete' => function (UserModel $model) {
                        return  (yii::$app->user->identity->isAdmin() || yii::$app->user->identity->isTopManager()) && (yii::$app->user->can(RBAC::PERMISSION_BACKEND_USERS) && yii::$app->user->can(RBAC::PERMISSION_BACKEND_EDIT_RULES));
                    },
                ],
            ],
        ],
    ]); ?>


</div>
