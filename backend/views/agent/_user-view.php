<?php

/* @var $this View */
/* @var $model User */
/* @var $modelUserTransaction UserTransaction */

use common\models\AgentContact;
use common\models\User;
use common\models\UserDetail;
use common\models\UserTransaction;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\DetailView;
?>

<?= DetailView::widget([
    'model' => $model,
    'options' => [
        'class' => 'table table-striped table-bordered detail-view panel-body',
    ],
    'attributes' => [
        'id',
        [
            'label' => 'ФИО',
            'value' => function (User $model) {
                return $model->userDetail->fullNameWithMiddleName;
            },
        ],
        'email:email',
        'userDetail.phone',
        [
            'label' => 'Город',
            'attribute' => 'agentContact.city.title',
            'value' => function (User $model) {
                return !empty($model->agentContact->city->title) ? $model->agentContact->city->title : null;
            },
            'visible' => !empty($model->agentContact->city->title)
        ],
        [
            'label' => 'ИНН',
            'attribute' => 'agentContact.inn',
            'value' => function (User $model) {
                return !empty($model->agentContact->inn) ? $model->agentContact->inn : null;
            },
            'visible' => !empty($model->agentContact->inn)
        ],
        [
            'label' => 'Юридическое название',
            'attribute' => 'agentContact.legal_name',
            'value' => function (User $model) {
                return !empty($model->agentContact->legal_name) ? $model->agentContact->legal_name : null;
            },
            'visible' => !empty($model->agentContact->legal_name)
        ],
        'userDetail.date_of_birth:date',
        [
            'attribute' => 'userDetail.position',
            'visible' => !empty($model->userDetail->position),
        ],
        [
            'attribute' => 'status',
            'value' => function (User $model) {
                return User::getStatuses()[$model->status];
            },
        ],
        [
            'attribute' => 'role',
            'label' => 'Роли',
            'value' => function (User $model) {
                return implode(', ', ArrayHelper::getColumn($model->roles, 'description'));
            },
        ],
        'created_at:datetime',
        [
            'label' => 'Пароль',
            'format' => 'raw',
            'value' => function(User $model) {
                return Html::button('Сменить пароль', [
                        'class' => 'btn btn-success',
                        'style' => 'margin-left: 15px; background-color: #b10000; border-color: #b10000',
                        'data-toggle' => 'modal',
                        'data-target' => '#modal-change-password',
                    ]);
            }
        ],
        [
            'label' => 'Баланс',
            'format' => 'raw',
            'value' => function(User $model) {
                return Html::button('Пополнить баланс', [
                    'class' => 'btn btn-success',
                    'style' => 'margin-left: 15px; margin-right: 15px',
                    'data-toggle' => 'modal',
                    'data-target' => '#modal-sm',
                ]) . $model->currencyBalance;
            },
            'visible' => !$model->isSubAgent(),
        ]
    ],
]) ?>

<?= $this->render('forms/_form_top_up_balance', ['modelUserTransaction' => $modelUserTransaction]) ?>
<?= $this->render('forms/_form_change_password', ['model' => $model]) ?>
