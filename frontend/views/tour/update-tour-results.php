<?php
/* @var $this View */
/* @var $dataProvider ArrayDataProvider */

/* @var $scenario Model scenario */
use frontend\models\form\TourForm;
use frontend\widgets\Loader;
use sjaakp\loadmore\LoadMorePager;
use yii\widgets\ListView;
use yii\bootstrap4\Html;

?>
<div>
<?= Html::hiddenInput('isProcessed', $isProcessed) ?>
<?= Html::hiddenInput('pageCount', $pageCount) ?>
<?= Html::hiddenInput('resultsCount', $resultsCount) ?>
<?php if ($dataProvider): ?>
    <div class="results-wrapper">
    <div class="results-wrapper__topline">
        <div class="pc">
            <div class="results-wrapper__count">
                Найдено:
                <span class="results-wrapper__count-number"><?= Yii::t('app', '{n, plural, =0{# результатов} one{# результат} few{# результата} many{# результатов} other{# результатов}}', ['n' => $dataProvider->totalCount]) ?></span>
            </div>
            <a href="#" class="results-wrapper__sort-bttn active d-none"></a>
        </div>

        <div class="mobile_content_top">
            <h1 class="transfer-page-title">
                <a href="#sidebar-modal" data-toggle="modal">
                    <i class="list_ico"></i>
                </a>
                <?= Yii::t('app', '{n, plural, =0{# результатов} one{# результат} few{# результата} many{# результатов} other{# результатов}}', ['n' => $dataProvider->totalCount]) ?>
            </h1>
            <div class="filter_search_block"></div>
        </div>
        <div class="loadingio-spinner-spinner"><div class="ldio-inner">
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
            </div></div>
    </div>
    <?php
    /* Start result */
    $col = '';
    if ($scenario == TourForm::SCENARIO_WITHOUT_FLIGHTS) {
        $type = '2';
    } else {
        $type = '1';
        $col = '<span>Перелет</span>';
    }
    $header = <<<HTML
                                    <div class="results-wrapper__list-topline results-wrapper__list-topline_{$type}">
                                        <span>Дата заезда</span>
                                        {$col}
                                        <span>Тур</span>
                                        <span>Гостиница</span>
                                        <span>Ночей</span>
                                        <span>Питание</span>
                                        <span>Размещение</span>
                                        <span>Транспорт</span>
                                        <span>Цена</span>
                                    </div>
                                    HTML;
                            ?>
                            <div class="results-wrapper__list">
                                <div class="results-wrapper__list-inner position-relative">
                                    <?= Loader::widget(['id' => 'tour-list-view-loader']); ?>
                                    <?= ListView::widget([
                                        'dataProvider' => $dataProvider,
                                        'itemView' => '_item',
                                        'pager' => [
                                            'id' => 'tour-load-more',
                                            'class' => LoadMorePager::class,
                                            'label' => 'Ещё' . Html::tag('br') . Html::img('/img/items-pages-icons/icon-2.png'),
                                            'indicator' => '#tour-list-view-loader',
                                            'options' => [
                                                'class' => 'results-wrapper__show-more',
                                            ]
                                        ],
                                        'sorter' => [
                                            'linkOptions' => [
                                                'class' => 'nav-link',
                                            ],
                                            'options' => [
                                                'itemOptions' => [
                                                    'class' => 'nav-item',
                                                ],
                                                'class' => 'nav'
                                            ],
                                        ],
                                        'layout' => "{summary}\n$header\n{items}\n{pager}",
                                        'summary' => '<div class="summary results-wrapper__count results-wrapper__count-number mb-1">Показано {begin, number}-<span class="summary-end">{end, number}</span>.</div>',
                                    ]); ?>
                                </div>
                            </div>
                            <?php /* End result*/ ?>
                        </div>
                    <?php endif; ?>
</div>