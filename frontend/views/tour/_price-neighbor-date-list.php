<?php

use frontend\models\form\TourForm;
use yii\web\View;

/* @var $nearestDate array */
/* @var $guideByNearestDate array */
/* @var $modelTourForm TourForm */

$nearestDate = $nearestDate ?? [];
$guideByNearestDate = $guideByNearestDate ?? [];
?>

<?php foreach ($guideByNearestDate as $item) { ?>
    <?php if ($item['guide']->status == 1) { ?>
        <a href="#" class="date-second__card card-date-second card-date-second_profi swiper-slide price__block <?= date('d M', strtotime($modelTourForm->start_date)) == $item['date'] ? 'price__block_active' : '' ?>" data-start_date="<?= $item['dateStart'] ?>">
            <div class="card-date-second__user-label-profi">Profi</div>
            <div class="card-date-second__avatar">
                <?php if (!empty($item['guide']->leader_group_photo)) { ?>
                    <picture>
                        <source class="webpSource" srcset="/uploads/guides/<?= $item['guide']->id ?>/<?= $item['guide']->leader_group_photo ?>" type="image/webp"><img src="/uploads/guides/<?= $item['guide']->id ?>/<?= $item['guide']->leader_group_photo ?>" alt="photo" onerror="ImgError(this)">
                    </picture>
                <?php } else { ?>
                    <picture>
                        <source srcset="/img/gids/no-photo.png" type="image/webp"><img src="/img/gids/no-photo.png" alt="photo">
                    </picture>
                <?php } ?>
                <?php if ($item['guide']->verified == 1) { ?>
                    <div class="card-date-second__verification-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                        </svg>
                    </div>
                <?php } ?>
            </div>
            <div class="card-date-second__content">
                <div class="card-date-second__user-info">
                    <div class="card-date-second__name"><?= $item['guide']->leader_group ?></div>
                    <div class="card-date-second__last-name"></div>
                </div>
                <div class="card-date-second__information">
                    <div class="card-date-second__count-days">Дней: <span><?= $item['number_of_nights'] ?></span></div>
                    <div class="card-date-second__count-places">Мест: <span><?= $item['number_of_seats'] ?></span></div>
                </div>
                <div class="card-date-second__bottom">
                    <div class="card-date-second__date"><?= $item['date'] ?></div>
                    <div class="card-date-second__price"><?= $item['price'] ?></div>
                </div>
            </div>
        </a>
    <?php } else if ($item['guide']->status == 2) { ?>
        <a href="#" class="date-second__card card-date-second card-date-second_top swiper-slide price__block <?= date('d M', strtotime($modelTourForm->start_date)) == $item['date'] ? 'price__block_active' : '' ?>" data-start_date="<?= $item['dateStart'] ?>">
            <div class="card-date-second__user-label-top">Top</div>
            <div class="card-date-second__avatar">
                <?php if (!empty($item['guide']->leader_group_photo)) { ?>
                    <picture>
                        <source class="webpSource" srcset="/uploads/guides/<?= $item['guide']->id ?>/<?= $item['guide']->leader_group_photo ?>" type="image/webp"><img src="/uploads/guides/<?= $item['guide']->id ?>/<?= $item['guide']->leader_group_photo ?>" alt="photo" onerror="ImgError(this)">
                    </picture>
                <?php } else { ?>
                    <picture>
                        <source srcset="/img/gids/no-photo.png" type="image/webp"><img src="/img/gids/no-photo.png" alt="photo">
                    </picture>
                <?php } ?>
                <?php if ($item['guide']->verified == 1) { ?>
                    <div class="card-date-second__verification-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                        </svg>
                    </div>
                <?php } ?>
            </div>
            <div class="card-date-second__content">
                <div class="card-date-second__user-info">
                    <div class="card-date-second__name"><?= $item['guide']->leader_group ?></div>
                    <div class="card-date-second__last-name"></div>
                </div>
                <div class="card-date-second__information">
                    <div class="card-date-second__count-days">Дней: <span><?= $item['number_of_nights'] ?></span></div>
                    <div class="card-date-second__count-places">Мест: <span><?= $item['number_of_seats'] ?></span></div>
                </div>
                <div class="card-date-second__bottom">
                    <div class="card-date-second__date"><?= $item['date']?></div>
                    <div class="card-date-second__price"><?= $item['price'] ?></div>
                </div>
            </div>
        </a>
    <?php } else { ?>
        <a href="#" class="date-second__card card-date-second card-date-second_verification swiper-slide price__block <?= date('d M', strtotime($modelTourForm->start_date)) == $item['date'] ? 'price__block_active' : '' ?>" data-start_date="<?= $item['dateStart'] ?>">
            <div class="card-date-second__avatar">
                <?php if (!empty($item['guide']->leader_group_photo)) { ?>
                    <picture>
                        <source class="webpSource" srcset="/uploads/guides/<?= $item['guide']->id ?>/<?= $item['guide']->leader_group_photo ?>" type="image/webp"><img src="/uploads/guides/<?= $item['guide']->id ?>/<?= $item['guide']->leader_group_photo ?>" alt="photo" onerror="ImgError(this)">
                    </picture>
                <?php } else { ?>
                    <picture>
                        <source srcset="/img/gids/no-photo.png" type="image/webp"><img src="/img/gids/no-photo.png" alt="photo">
                    </picture>
                <?php } ?>
                <?php if ($item['guide']->verified == 1) { ?>
                    <div class="card-date-second__verification-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                        </svg>
                    </div>
                <?php } ?>
            </div>
            <div class="card-date-second__content">
                <div class="card-date-second__user-info">
                    <div class="card-date-second__name"><?= $item['guide']->leader_group ?></div>
                    <div class="card-date-second__last-name"></div>
                </div>
                <div class="card-date-second__information">
                    <div class="card-date-second__count-days">Дней: <span><?= $item['number_of_nights'] ?></span></div>
                    <div class="card-date-second__count-places">Мест: <span><?= $item['number_of_seats'] ?></span></div>
                </div>
                <div class="card-date-second__bottom">
                    <div class="card-date-second__date"><?= $item['date'] ?></div>
                    <div class="card-date-second__price"><?= $item['price'] ?></div>
                </div>
            </div>
        </a>
    <?php } ?>
<?php } ?>