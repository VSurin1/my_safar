<?php
/* @var $this View */
/* @var $user User */

/* @var $dataProvider ActiveDataProvider */

use common\models\AgentBalanceLog;
use common\models\User;
use frontend\widgets\Loader;
use frontend\widgets\Price;
use sjaakp\loadmore\LoadMorePager;
use yii\bootstrap4\Html;
use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\web\View;

use frontend\assets\UserBalanceAsset;

UserBalanceAsset::register($this);

$this->title = 'Коммисия';
?>

<section class="inner-page-wrapper">
    <div class="container">
        <div class="inner-page-wrapper__inner">
            <div class="row">
                <?= $this->render('_sidebar') ?>
                <div class="col-lg-9">
                    <h1 class="account-page__title">
                        Ваш баланс:
                        <span><?= Price::widget(['price' => $user->agentGeneralInformation->balance]) ?></span>
                    </h1>

                    <?php if ($dataProvider): ?>
                        <div class="results-wrapper">
                            <div class="results-wrapper__topline"></div>
                            <?php /* Start result */ ?>
                            <div class="results-wrapper__list">
                                <div class="results-wrapper__list-inner position-relative">
                                    <?= Loader::widget(['id' => 'balance-list-view-loader']); ?>
                                    <?= GridView::widget([
                                        'dataProvider' => $dataProvider,
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
                                            'typeAsString',
                                            [
                                                'attribute' => 'change',
                                                'value' => function (AgentBalanceLog $model) {
                                                    return Price::widget(['price' => $model->change]);
                                                }
                                            ],
                                            'comment:ntext',
                                            'created_at:datetime',
                                        ],
                                        'pager' => [
                                            'id' => 'balance-load-more',
                                            'class' => LoadMorePager::class,
                                            'label' => 'Ещё' . Html::tag('br') . Html::img('/img/items-pages-icons/icon-2.png'),
                                            'indicator' => '#balance-list-view-loader',
                                            'options' => [
                                                'class' => 'results-wrapper__show-more',
                                            ]
                                        ],
                                        'summary' => '<div class="summary results-wrapper__count results-wrapper__count-number mb-1">Показано {begin, number}-<span class="summary-end">{end, number}</span> из {totalCount, number}.</div>',
                                    ]); ?>
                                </div>
                            </div>
                            <?php /* End result*/ ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

