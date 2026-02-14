<?php use yii\helpers\Url;

$category = Yii::$app->request->get('category')
?>
<section class="page-wrap layout-default">
    <main class="page">
        <div itemscope="itemscope" itemtype="http://schema.org/Product" id="city-listing" class="content"
             data-v-28d27515="">
            </span><span itemprop="aggregaterating" itemscope="itemscope" itemtype="http://schema.org/aggregaterating">
          <meta itemprop="ratingValue" content="4.8464">
          <meta itemprop="reviewCount" content="13377">
        </span>
            <div class="p-header" data-v-ac08c3ac="" data-v-28d27515="">
                <div class="image-wrap" data-v-ac08c3ac="">
                    <div class="inner-wrap" data-v-ac08c3ac="">
                        <img src="/css/excursion/index/main.jpeg" class="image" data-v-ac08c3ac="">
                    </div>
                </div>
                <div class="content-wrap" data-v-ac08c3ac="">
                    <div class="wrap" data-v-ac08c3ac="">
                        <nav itemscope="itemscope" itemtype="https://schema.org/BreadcrumbList" class="location-crumbs"
                             data-v-70cff856="" data-v-2e75c094="" data-v-ac08c3ac="">
                            <li itemprop="itemListElement" itemscope="itemscope" itemtype="https://schema.org/ListItem"
                                class="location-crumbs__list" data-v-70cff856="">
                                <a href="/" itemprop="item" class="link"
                                   data-v-70cff856="">
                                    <span itemprop="name" data-v-70cff856="">Экскурсии</span>
                                    <meta itemprop="position" content="1" data-v-70cff856="">
                                </a></li>
                                <span>/</span>
                            <? if (isset($country)): ?>
                                <li itemprop="itemListElement" itemscope="itemscope"
                                    itemtype="https://schema.org/ListItem" class="location-crumbs__list item2"
                                    data-v-70cff856="">
                                    <a href="" itemprop="item" class="link"
                                       data-v-70cff856="">
                                        <span itemprop="name" data-v-70cff856=""><?= $country ?></span>
                                    </a>
                                </li>
                                <span>/</span>

                                <? if (!$city): ?>
                                    <style>
                                        .item2[data-v-70cff856]::after {
                                            content: none;
                                        }
                                    </style>
                                <? endif; ?>

                            <? endif; ?>
                            <? if (isset($city)): ?>
                                <span itemprop="itemListElement" itemscope="itemscope"
                                      itemtype="https://schema.org/ListItem"
                                      data-v-70cff856=""><span itemprop="name" data-v-70cff856=""><?= $city ?></span>
                                  <meta itemprop="position" content="3" data-v-70cff856="">
                                  <meta itemprop="item" content="" data-v-70cff856="">
                                </span>
                            <? endif; ?>

                        </nav>
                        <div class="content" data-v-ac08c3ac="">
                            <div class="header__helper" data-v-ac08c3ac="">
                                <h1 class="header" data-v-ac08c3ac="">Экскурсии в <?= $city ?></h1>
                                <div class="extra-header" data-v-ac08c3ac="">Мы подобрали
                                    наиболее подходящие экскурсии в соответствии с вашим
                                    запросом
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div data-v-28d27515="">
                <div class="p-search-controls" data-v-80c046c6="" data-v-28d27515="">
                    <div id="listing-content-start" class="bottom" data-v-80c046c6="">
                        <div class="wrap" data-v-80c046c6="">
                            <div class="bottom-wrapper show-sort-labels show-exp-type-filter" data-v-80c046c6="">
                                <div class="sorting-and-count" data-v-7142e30b="" data-v-80c046c6=""><!---->

                                    <div class="sorting-mobile" data-v-7142e30b="">
                                        <div open="open" data-v-c1353fa0="" data-v-7142e30b="">
                                            <div class="sorting-selected" data-v-c1353fa0=""><i class="icon"
                                                                                                data-v-3f2998e8=""
                                                                                                data-v-c1353fa0="">
                                                    <svg width="20" height="20" role="img" data-v-3f2998e8="">
                                                        <use xlink:href="#sort_desc" data-v-3f2998e8=""></use>
                                                    </svg>
                                                </i><span class="sorting-selected-text" data-v-c1353fa0="">По популярности</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="exp-type-filter" data-v-80c046c6="">
                                    <a href="<?= Url::current(['category' => 'all']) ?>" style="text-decoration: none;">
                                        <div class="radio-input radio-button" data-v-7f686fa0="" data-v-80c046c6="">
                                            <div class="check" data-v-7f686fa0="">
                                                <div <?php if (!$category || $category == 'all'): ?>  class="checked" <?php else: ?>  style="display:none;"  <?php endif ?>
                                                        class="checked"
                                                        data-v-7f686fa0=""></div>
                                            </div>
                                            <div class="label_wrapper" data-v-7f686fa0=""><span
                                                        data-v-7f686fa0=""><label
                                                            data-v-7f686fa0=""
                                                            data-v-80c046c6=""> Все </label></span></div>
                                        </div>
                                    </a>

                                    <div class="radio-input radio-button" data-v-7f686fa0="" data-v-80c046c6="">
                                        <a href="<?= Url::current(['category' => 'individual']) ?>"
                                           style="text-decoration: none;">
                                            <div class="check" data-v-7f686fa0="">
                                                <div <?php if (isset($category) && $category == 'individual'): ?>  class="checked" <?php else: ?>  style="display:none;"   <?php endif ?>
                                                        data-v-7f686fa0=""></div>
                                            </div>
                                            <div class="label_wrapper" data-v-7f686fa0=""><span
                                                        data-v-7f686fa0=""><label
                                                            data-v-7f686fa0=""
                                                            data-v-80c046c6="">Индивидуальные</label></span><span
                                                        class="exp-type-desc tooltip has-tooltip" data-v-7f686fa0=""
                                                        data-v-80c046c6=""
                                                        data-original-title="null">
                                                <i class="icon" data-v-3f2998e8=""
                                                   data-v-80c046c6=""
                                                   data-v-7f686fa0="">
                                                    <svg width="16"
                                                         height="16"
                                                         role="img"
                                                         data-v-3f2998e8="">
                                        </a>
                                        <use xlink:href="#info" data-v-3f2998e8=""></use>
                                        </svg></i></span></div>
                                </div>

                                <a href="<?= Url::current(['category' => 'group']) ?>"
                                   style="text-decoration: none;">
                                    <div class="radio-input radio-button" data-v-7f686fa0="" data-v-80c046c6="">

                                        <div class="check" data-v-7f686fa0="">
                                            <div <?php if (isset($category) && $category == 'group'): ?>  class="checked" <?php else: ?>  style="display:none;" <?php endif ?>
                                                    data-v-7f686fa0=""></div>
                                        </div>
                                        <div class="label_wrapper" data-v-7f686fa0=""><span data-v-7f686fa0=""><label
                                                        data-v-7f686fa0=""
                                                        data-v-80c046c6=""> Групповые </label></span><span
                                                    class="exp-type-desc tooltip has-tooltip"
                                                    data-v-7f686fa0="" data-v-80c046c6="" data-original-title="null"><i
                                                        class="icon"
                                                        data-v-3f2998e8="" data-v-80c046c6="" data-v-7f686fa0=""><svg
                                                            width="16" height="16"
                                                            role="img" data-v-3f2998e8="">
                                              <use xlink:href="#info" data-v-3f2998e8=""></use>
                                            </svg></i></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="wrap" data-v-1022c06f="" data-v-28d27515=""><!----></div>
        <div page="1" show-factoids="true" class="exp-snippet-list" data-v-7817bf3a="" data-v-28d27515="">
            <div class="wrap" data-v-1022c06f="" data-v-7817bf3a="">
                <div class="list-wrap" data-v-1022c06f="" data-v-7817bf3a="">
                    <?php
                    foreach ($excursions as $k => $excursion): ?>
                        <? if ($k == 5): ?>
                            <?= $this->render('_support') ?>
                        <? else: ?>
                            <div class="exp-list-item-wrapper" data-v-1022c06f="" data-v-7817bf3a="">
                                <div class="exp-wrapper" data-v-24a23c14="" data-v-7817bf3a="" data-v-1022c06f="">
                                    <div class="exp-snippet" data-v-24a23c14="">
                                        <div expurl="" data-v-24a23c14=""></div>
                                        <a href="<?= Url::to(['excursion/view', 'id' => $excursion->id]) ?>"
                                           class="header" data-v-24a23c14="">
                                            <div class="exp-pic-outer" data-v-bd4edf5a="" data-v-24a23c14="">
                                                <img class="exp-pic lazy-image"
                                                     style="aspect-ratio:4/3;object-fit:cover;" data-v-3c18f6f9=""
                                                     data-v-bd4edf5a=""
                                                     src="<?= $excursion->getImageLink() ?>" alt="">
                                                <div class="exp-pic-gradients" data-v-bd4edf5a=""></div>
                                            </div>
                                            <?php if (isset($excursion->discount)): ?>
                                                <div class="discount" data-v-6b4b032a="" data-v-24a23c14="">скидка
                                                    <div class="discount-rate"
                                                         data-v-6b4b032a=""><?= $excursion->discount ?>%
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <div class="favorites" data-v-de46c38a="" data-v-24a23c14="">
                                                <svg role="img" data-v-de46c38a=""
                                                     class="">
                                                    <use xlink:href="#heart" data-v-de46c38a=""></use>
                                                </svg>
                                            </div>
                                            <div class="type" data-v-39a95386=""
                                                 data-v-24a23c14="" data-v-24a23cg14=""><?= $excursion->getCategories($excursion->category) ?></div>
                                        </a>
                                        <div class="general" data-v-24a23c14="">
                                            <a href="<?= Url::to(['excursion/view', 'id' => $excursion->id]) ?>"
                                               class="guide" data-v-df21c872="" data-v-24a23c14="">
                                                <img class="guide-pic lazy-image" data-v-3c18f6f9=""
                                                     data-v-df21c872=""
                                                     src="<?= $excursion->getGuideAvatarLink() ?>">
                                                <div class="guide-name"
                                                     data-v-df21c872=""><?= $excursion->guide_name ?></div>
                                            </a>
                                        </div>
                                        <div class="exp-content" data-v-7b325b1e="" data-v-24a23c14="">
                                            <div class="exp-content-top" data-v-7b325b1e="">
                                                <a href="<?= Url::to(['excursion/view', 'id' => $excursion->id]) ?>"
                                                   class="title"
                                                   data-v-7b325b1e=""> <?= $excursion->title ?></a>
                                            </div>
                                            <div class="tagline" data-v-7b325b1e="">
                                                <?= mb_substr($excursion->short_description, 0, 200, 'UTF-8') ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        <? endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?= $this->render('/layouts/pagination', ['pagination' => $pagination]) ?>
        </div>
    </main>
</section>

<style>
    .excursion-container {
        padding: 70px 0 0 0;
    }
    .page-wrap {
        height: 100%;
    }
    .checked {
        background: #2575bf !important;
    }
    .exp-snippet-list {
        border-radius: 1rem;
        padding: 25px;
        z-index: 1;
    }
    .exp-wrapper .title {
        font-family: 'Inter', sans-serif;
        font-size: 21px;
        font-weight: 800;
    }
    .exp-snippet-list .exp-snippet:hover .title{
        color: #104050;
    }
    .exp-wrapper .tagline {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }
    .location-crumbs__list::after {
        content: none !important;
    }
    .location-crumbs span {
        margin: 0 5px;
    }
    .header__helper {
        margin: 30px 0 12px !important;
    }
    .p-header .wrap {
        padding: 20px 20px;
    }
    .guide-pic[data-v-df21c872] {
        object-fit: cover;
    }
</style>