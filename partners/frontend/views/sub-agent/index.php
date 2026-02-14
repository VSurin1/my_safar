<?php

use partners\frontend\models\User;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use common\models\Country;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Мои субагенты';
?>

<div class="page-agent-manager">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <?= Html::a('<i class="bx bx-home-alt"></i>', ['/']) ?>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $this->title ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <a href="<?= Url::to(['create']) ?>" class="btn btn-success px-5" style="margin-bottom: 15px;">
        <i class="bx bx-message-square-edit" style="margin-top: -22px;"></i>Добавить субагента
    </a>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'tableOptions' => ['class' => 'table mb-0'],
                    'headerRowOptions' => ['class' => 'table-light'],
                    'summary' => '',
                    'emptyText' => 'Результатов не найдено.',
                    'columns' => [
                        'id',
                        [
                            'label' => 'ФИО',
                            'value' => function(User $model) {
                                return $model->fullName;
                            }
                        ],
                        [
                            'attribute' => 'email',
                            'label' => 'Почта',
                        ],
                        [
                            'attribute' => 'phone',
                            'label' => 'Номер телефона',
                        ],
                        [
                            'attribute' => 'country',
                            'label' => 'Страна',
                            'value' => function (User $model) {
                                return Country::getArrayForDropdown([], false)[$model['country_id']] ?? null;
                            }
                        ],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            'template' => '{view} {update} {delete}',
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>
