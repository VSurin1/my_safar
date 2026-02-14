<?php

use common\models\blog\BlogArticle;
use common\models\blog\BlogSettings;

/* @var $model BlogArticle */
/* @var $modeBlogSettings BlogSettings */
/* @var $class string */
?>

<article class="<?= $class ?>">
    <div class="post-card-1 large border-radius-10 hover-up">
        <div class="post-thumb thumb-overlay img-hover-slide position-relative" style="background-image: url(<?= $model->getImageMain()->getImageLink() ?>)">
            <a class="img-link" href="<?= $model->linkArticle ?>"></a>

            <?php if ($model->articleCategory) { ?>
                <div class="post-meta-1 mb-20">
                    <?php foreach ($model->articleCategory as $item) { ?>
                        <?php if (empty($item->category)) { continue; } ?>

                        <a href="<?= $item->category->linkCategory ?>" class="tag-category bg-info shadown-1 text-white button-shadow hover-up-3">
                            <?= $item->category->title ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
        <div class="post-content p-30">
            <div class="post-card-content">
                <div class="entry-meta meta-2 float-left font-md mb-10">
                    <span class="post-on"><?= $model->getDateArticle('d F') ?></span>
                </div>

                <h4 class="post-title mb-30">
                    <a href="<?= $model->linkArticle ?>"><?= $model->title ?></a>
                </h4>

                <div class="post-meta-2 font-md">
                    <?php if ($modeBlogSettings->getAvatar()) { ?>
                        <img src="<?= $modeBlogSettings->getAvatar() ?>" >
                    <?php } ?>
                    <span class="author-namge"><?= $modeBlogSettings->author ?></span>
                </div>
            </div>
        </div>
    </div>
</article>