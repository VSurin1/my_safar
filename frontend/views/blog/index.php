<?php

use frontend\assets\BlogAsset;
use common\models\blog\BlogSettings;
use common\models\blog\BlogArticle;
use common\helpers\TextHelper;

/* @var $modeBlogSettings BlogSettings */
/* @var $searchModel frontend\models\search\blog\BlogArticleSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lastArticles BlogArticle */

BlogAsset::register($this);

$this->title = Yii::t('app', 'Блог');
$this->registerMetaTag(['name' => 'description', 'content' => 'Блог - это наш онлайн журнал, наполненный записями, фотографиями, мультимедиа и интересными фактами о сервисе Safar Travel и туризме.']);
$this->registerMetaTag(['name' => 'keywords', 'content' => 'блог, статья, туристам, партнерам, агентам, обновления, запись']);

$countBigArticle = 4;
?>

<div class="scroll-progress bg-brand-1"></div>

<main>
    <section class="pt-90 pb-35 bg-brand-4">
        <div class="container">
            <div class="archive-header">
                <div class="archive-header-title">
                    <h1 class="font-heading mb-30"><?= $modeBlogSettings->title_page ?>
                        <sub>
                            <?= $dataProvider->getTotalCount() ?>
                            <?= TextHelper::pluralization($dataProvider->getTotalCount(), [ Yii::t('app', 'запись'),  Yii::t('app', 'записи'),  Yii::t('app', 'записей')])?>
                        </sub>
                    </h1>
                    <p class="mb-0">
                        <?= $modeBlogSettings->desc ?>
                    </p>
                </div>
                <div class="breadcrumb">
                    <a href="/" rel="nofollow"><?= Yii::t('app', 'Главная') ?></a>
                    <span></span> <?= Yii::t('app', 'Блог') ?>
                </div>
            </div>
        </div>
    </section>
    <?php if ($lastArticles) { ?>
        <section class="featured-slider-1 pt-65 pb-65">
            <div class="position-relative">
                <div class="featured-slider-1-arrow color-white"></div>
                <div class="container">
                    <div class="hero-1 featured-slider-1-items mb-65">
                        <?php /** @var $lastArticle BlogArticle  */ ?>
                        <?php foreach ($lastArticles as $lastArticle) { ?>
                            <div class="slider-single">
                                <div class="row">
                                    <div class="col-lg-6 align-self-center">
                                        <div class="post-meta-1 mb-20">
                                            <?php if ($lastArticle->articleCategory) { ?>
                                                <div class="post-meta-1 mb-20">
                                                    <?php foreach ($lastArticle->articleCategory as $item) { ?>
                                                        <?php if (empty($item->category)) { continue; } ?>

                                                        <a href="<?= $item->category->linkCategory ?>"
                                                           class="tag-category bg-brand-4 shadown-1 text-dark button-shadow hover-up-3"
                                                        ><?= $item->category->title ?></a>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>

                                            <span class="post-date text-muted font-md"><?= $lastArticle->getDateArticle() ?></span>
                                        </div>
                                        <h2 class="post-title mb-30">
                                            <a href="<?= $lastArticle->linkArticle ?>">
                                                <?= $lastArticle->title ?>
                                            </a>
                                        </h2>
                                        <div class="post-excerpt text-grey-400 mb-30">
                                            <?= $lastArticle->getDescription()->data; ?>
                                        </div>
                                        <div class="post-meta-2 font-md d-flext align-self-center mb-md-30">
                                            <?php if ($modeBlogSettings->getAvatar()) { ?>
                                                <img src="<?= $modeBlogSettings->getAvatar() ?>" >
                                            <?php } ?>

                                            <span class="author-namge"><?= $modeBlogSettings->author ?></span>
                                        </div>
                                    </div>
                                    <?php if (!empty($lastArticle->getImageMain()->getImageLink())) { ?>
                                        <div class="col-lg-6">
                                            <div class="border-radius-10 blog-slider-big-image" style="background: url('<?= $lastArticle->getImageMain()->getImageLink() ?>')"></div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="container" style="display: none">
                <div class="featured-slider-1-nav row">
                    <?php foreach ($lastArticles as $lastArticle) { ?>
                        <div class="col d-flex transition-normal latest-small-thumb"></div>
                    <?php } ?>
                </div>
            </div>
        </section>
    <?php } ?>
    <section class="recent-posts pt-65 pb-30 position-relative">
        <div class="bg-square-2"></div>
        <div class="container">
            <div class="header-title mb-65">
                <h3 class="font-heading mb-0 wow fadeIn animated"><?= Yii::t('app', 'Записи блога') ?>:</h3>
                <span class="sub-header-title text-grey-400 wow fadeIn animated"><?= Yii::t('app', 'Не пропустите обновления') ?></span>
            </div>
            <div class="row">
                <?php foreach ($dataProvider->getModels() as $key => $item) { ?>
                    <?php if ($key > ($countBigArticle - 1)) { continue; } ?>

                    <?=
                        $this->render('article-big', [
                            'model' => $item,
                            'modeBlogSettings' => $modeBlogSettings,
                            'class' => 'col-lg-6 col-md-6 mb-30 wow fadeIn animated'
                        ])
                    ?>
                <?php } ?>
            </div>
        </div>
    </section>
    <div class="trending position-relative pb-65">
        <div class="container">
            <div class="row blog-index-article-content">
                <?php foreach ($dataProvider->getModels() as $key => $item) { ?>
                    <?php if ($key < $countBigArticle) { continue; } ?>

                    <?= $this->render('article', ['model' => $item, 'modeBlogSettings' => $modeBlogSettings]) ?>
                <?php } ?>
            </div>
            <div class="text-center mt-65">
                <button
                    class="btn btn-lg bg-dark text-white d-inline-block btn-blog-search-more"
                    style="background-color: var(--red-color)!important;"
                    data-page="1"
                    data-count="<?= $dataProvider->getCount() ?>"
                    data-total="<?= $dataProvider->getTotalCount() ?>"
                ><?= Yii::t('app', 'Показать еще записи') ?></button>
            </div>
        </div>
    </div>
</main>

<style>
    .pulse-call__button {
        left: 3%;
    }
    #popupCall {
        left: 2%;
        right: inherit;
    }
</style>