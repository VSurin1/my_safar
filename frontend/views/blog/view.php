<?php

use frontend\assets\BlogAsset;
use common\models\blog\BlogArticle;
use common\models\blog\BlogArticleContent;
use common\models\blog\BlogSettings;

/* @var $model BlogArticle */
/* @var $lastArticles BlogArticle */
/* @var $modeBlogSettings BlogSettings */
/* @var $text1 null|BlogArticleContent */
/* @var $text2 null|BlogArticleContent */
/* @var $text3 null|BlogArticleContent */
/* @var $text4 null|BlogArticleContent */
/* @var $text5 null|BlogArticleContent */
/* @var $text6 null|BlogArticleContent */
/* @var $text7 null|BlogArticleContent */
/* @var $text8 null|BlogArticleContent */
/* @var $text9 null|BlogArticleContent */
/* @var $text10 null|BlogArticleContent */
/* @var $text11 null|BlogArticleContent */
/* @var $text12 null|BlogArticleContent */
/* @var $text13 null|BlogArticleContent */
/* @var $text14 null|BlogArticleContent */
/* @var $text15 null|BlogArticleContent */
/* @var $typeImage1 null|common\models\blog\BlogArticleContent */
/* @var $typeImage2 null|common\models\blog\BlogArticleContent */
/* @var $typeImage3 null|common\models\blog\BlogArticleContent */
/* @var $typeImage4 null|common\models\blog\BlogArticleContent */
/* @var $typeImage5 null|common\models\blog\BlogArticleContent */

BlogAsset::register($this);

$this->title = Yii::t('app', 'Страница блога');
?>

<main>
    <div class="container single-content">
        <div class="entry-header entry-header-style-1 mt-50 mb-50 pt-50">
                <div class="post-meta-1 mb-20">
                    <?php if ($model->articleCategory) { ?>
                        <?php foreach ($model->articleCategory as $articleCategory) { ?>
                            <a href="<?= $articleCategory->category->linkCategory ?>" class="tag-category bg-brand-1 shadown-1 text-dark button-shadow hover-up-3"
                               tabindex="0"><?= $articleCategory->category->title ?></a>
                        <?php } ?>
                    <?php } ?>

                    <span class="post-date text-muted font-md"><?= $model->dateArticle ?></span>
                </div>

            <h1 class="entry-title mb-50 fw-700 text-left">
                <?= $model->title ?>
            </h1>
        </div>
        <!--end single header-->
        <?php if ($typeImage1->enabled && $typeImage1->getImageLink()) { ?>
            <figure class="image mb-30 m-auto text-center border-radius-10 hover-up-3 blog-main-image">
                <img class="border-radius-10" src="<?= $typeImage1->getImageLink() ?>" alt="post-title" />
            </figure>
        <?php } ?>
        <!--figure-->
        <article class="entry-wraper mb-50 mt-50">
            <?php if (!empty($text1->data) && $text1->enabled) { ?>
                <div class="excerpt mb-30">
                    <p><?= $text1->data ?></p>
                </div>
            <?php } ?>
            <div class="entry-main-content wow fadeIn animated">
                <?php if (!empty($text2->data) && $text2->enabled) { ?>
                    <p><?= $text2->data ?></p>
                <?php } ?>
                <?php if (!empty($text3->data) && $text3->enabled) { ?>
                    <hr class="wp-block-separator is-style-dots">
                    <p><?= $text3->data ?></p>
                <?php } ?>

                <?php if (
                        !empty($typeImage2) && $typeImage2->enabled && $typeImage2->getImageLink()
                        || !empty($typeImage3) && $typeImage3->enabled && $typeImage3->getImageLink()
                        || !empty($typeImage4) && $typeImage4->enabled && $typeImage4->getImageLink()
                ) { ?>
                    <figure class="wp-block-gallery columns-3 wp-block-image">
                        <ul class="blocks-gallery-grid">
                            <?php if (!empty($typeImage2) && $typeImage2->enabled && $typeImage2->getImageLink()) { ?>
                                <li class="blocks-gallery-item">
                                    <img class="border-radius-5" src="<?= $typeImage2->getImageLink() ?>">
                                </li>
                            <?php } ?>

                            <?php if (!empty($typeImage3) && $typeImage3->enabled && $typeImage3->getImageLink()) { ?>
                                <li class="blocks-gallery-item">
                                    <img class="border-radius-5" src="<?= $typeImage3->getImageLink() ?>">
                                </li>
                            <?php } ?>

                            <?php if (!empty($typeImage4) && $typeImage4->enabled && $typeImage4->getImageLink()) { ?>
                                <li class="blocks-gallery-item">
                                    <img class="border-radius-5" src="<?= $typeImage4->getImageLink() ?>">
                                </li>
                            <?php } ?>
                        </ul>
                        <?php if (!empty($text4->data) && $text4->enabled) { ?>
                            <figcaption> <i class="ti-credit-card mr-5"></i><?= $text4->data ?></figcaption>
                        <?php } ?>
                    </figure>
                    <hr class="section-divider">
                <?php } ?>

                <?php if (!empty($text5->data) && $text5->enabled) { ?>
                    <p><?= $text5->data ?></p>
                <?php } ?>
                <?php if (!empty($text6->data) && $text6->enabled) { ?>
                    <h2><?= $text6->data ?></h2>
                <?php } ?>
                <?php if (!empty($text7->data) && $text7->enabled) { ?>
                    <p><?= $text7->data ?></p>
                <?php } ?>
                <?php if (!empty($text8->data) && $text8->enabled) { ?>
                    <blockquote>
                        <p><?= $text8->data ?></p>
                    </blockquote>
                <?php } ?>
                <?php if (!empty($text9->data) && $text9->enabled) { ?>
                    <p><?= $text9->data ?></p>
                <?php } ?>
                <?php if (!empty($text10->data) && $text10->enabled) { ?>
                    <h3><?= $text10->data ?></h3>
                <?php } ?>

                <?php if (!empty($typeImage5) && $typeImage5->enabled && $typeImage5->getImageLink()) { ?>
                    <hr class="wp-block-separator is-style-wide">
                    <div class="wp-block-image">
                        <figure class="text-center is-resized">
                            <img class="border-radius-5" src="<?= $typeImage5->getImageLink() ?>">

                            <?php if (!empty($text11->data) && $text11->enabled) { ?>
                                <figcaption><?= $text11->data ?></figcaption>
                            <?php } ?>
                        </figure>
                    </div>
                <?php } ?>

                <?php if (!empty($text12->data) && $text12->enabled) { ?>
                    <p><?= $text12->data ?></p>
                <?php } ?>
                <?php if (!empty($text13->data) && $text13->enabled) { ?>
                    <p><?= $text13->data ?></p>
                <?php } ?>
                <?php if (!empty($text14->data) && $text14->enabled) { ?>
                    <hr class="section-divider">
                    <p><?= $text14->data ?></p>
                <?php } ?>
                <?php if (!empty($text15->data) && $text15->enabled) { ?>
                    <p><?= $text15->data ?></p>
                <?php } ?>
            </div>
            <?php if ($model->articleTag) { ?>
                <div class="entry-bottom mt-50 mb-30 wow fadeIn animated">
                    <div class="tags w-sm-100">
                        <h5 class="mb-15">Tags: </h5>
                        <?php foreach ($model->articleTag as $articleTag) { ?>
                            <?php if (!empty($articleTag->tag)) { ?>
                                <a href="<?= $articleTag->tag->linkTag ?>" rel="tag" class="hover-up-3 mb-15"><?= $articleTag->tag->title ?></a>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>

            <?php if ($lastArticles) { ?>
                <div class="single-more-articles border-radius-10">
                    <div class="widget-header-2 position-relative mb-30">
                        <h5 class="mb-30 font-heading"><?= Yii::t('app', 'Новые записи') ?></h5>
                        <button class="single-more-articles-close"><i class="elegant-icon icon_close"></i></button>
                    </div>
                    <div class="post-block-list post-module-1">
                        <ul class="list-post">
                            <?php foreach ($lastArticles as $lastArticle) { ?>
                                <li>
                                    <div class="d-flex latest-small-thumb">
                                        <?php if (!empty($lastArticle->getImageMain()->getImageLink())) { ?>
                                            <div class="post-thumb d-flex mr-15 border-radius-10 img-hover-scale overflow-hidden">
                                                <a class="color-white" href="<?= $lastArticle->linkArticle ?>" tabindex="0">
                                                    <img src="<?= $lastArticle->getImageMain()->getImageLink() ?>" >
                                                </a>
                                            </div>
                                        <?php } ?>

                                        <div class="post-content media-body align-self-center">
                                            <h5 class="post-title mb-15 text-limit-3-row font-medium">
                                                <a href="<?= $lastArticle->linkArticle ?>" tabindex="0"><?= $lastArticle->title ?></a>
                                            </h5>
                                            <div class="entry-meta meta-1 float-left font-sm">
                                                <span class="post-on has-dot">
                                                    <?= $lastArticle->dateArticle ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <?php } ?>
        </article>
    </div>
</main>

<div class="dark-mark"></div>

<style>
    .pulse-call__button {
        left: 3%;
    }
    #popupCall {
        left: 2%;
        right: inherit;
    }
</style>