<section data-v-5eb29ce8="" data-v-e9d6a34e="" class="expage-other-exps" data-v-1022c06f="">
    <section data-v-63983812="" data-v-5eb29ce8="" class="exp-selection">
        <div data-v-7817bf3a="" data-v-63983812="" class="exp-snippet-list">
            <div data-v-1022c06f="" data-v-7817bf3a="" class="wrap">
                <div data-v-7817bf3a="" data-v-1022c06f="" class="list-wrap">
                    <?php use common\models\Excursion;
                    use yii\helpers\Url;

                    $excursions = Excursion::getOtherExcursions($excursion_id) ?>
                    <?php foreach ($excursions as $item): ?>
                        <div data-v-7817bf3a="" data-v-1022c06f="" class="exp-list-item-wrapper">
                            <div data-v-24a23c14="" data-v-7817bf3a="" class="exp-wrapper"
                                 data-v-1022c06f="">
                                <div data-v-24a23c14="" class="exp-snippet">
                                    <a data-v-24a23c14="" href="<?= Url::to(['excursion/view', 'id' => $item->id]) ?>" class="header">
                                        <div data-v-bd4edf5a="" data-v-24a23c14="" class="exp-pic-outer">
                                            <img data-v-3c18f6f9="" data-v-bd4edf5a=""
                                                 data-alt='Фото - Экскурсия: "Трансфер из аэропорта Стамбула в любую точку города"'
                                                 data-src="<?= $item->getImageLink() ?>"
                                                 class="exp-pic"
                                                 style="aspect-ratio: 4 / 3; object-fit: cover"
                                                 src="<?= $item->getImageLink() ?>"/>
                                            <div data-v-bd4edf5a="" class="exp-pic-gradients"></div>
                                        </div>
                                        <?php if (isset($item->discount)): ?>
                                            <div data-v-6b4b032a="" data-v-24a23c14="" class="discount">
                                                скидка
                                                <div data-v-6b4b032a="" class="discount-rate"><?= $item->discount ?>%
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div data-v-de46c38a="" data-v-24a23c14="" class="favorites">
                                            <svg data-v-de46c38a="" role="img" class="">
                                                <use data-v-de46c38a="" xlink:href="#heart"></use>
                                            </svg>
                                        </div>
                                        <div data-v-39a95386="" data-v-24a23c14="" class="type">
                                            <?= $item->getCategories($item->category) ?>
                                        </div>
                                        <!---->
                                    </a>
                                    <div data-v-24a23c14="" class="general">
                                        <a data-v-df21c872="" data-v-24a23c14="" href="<?= Url::to(['excursion/view', 'id' => $item->id]) ?>"
                                           class="guide"><img
                                                    data-v-3c18f6f9="" data-v-df21c872="" data-src=""
                                                    class="guide-pic lazy-image"
                                                    src="<?= $item->getGuideAvatarLink() ?>"/>
                                            <div data-v-df21c872="" class="guide-name"><?= $item->guide_name ?></div>
                                        </a>
                                    </div>
                                    <div data-v-7b325b1e="" data-v-24a23c14="" class="exp-content">
                                        <div data-v-7b325b1e="" class="exp-content-top">
                                            <!----><a data-v-7b325b1e="" href="<?= Url::to(['excursion/view', 'id' => $item->id]) ?>"
                                                      class="title"><?= $item->title ?>
                                                <span data-v-7b325b1e=""
                                                      title="<?= $item->title ?>"
                                                      class="instant"></span></a>
                                        </div>
                                        <div data-v-7b325b1e="" class="tagline">
                                            <?= $item->sub_title ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</section>

<style>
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
    .exp-pic-outer img {
        height: 293px;
    }
    .guide-pic[data-v-df21c872] {
        object-fit: cover;
    }
</style>