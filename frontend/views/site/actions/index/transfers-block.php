<?php

?>

<div class="transfers__container">
    <div class="transfers__items">
        <?php if (!empty($modelMainPageContent[0]->item1_after_slider) || !empty($modelMainPageContent[0]->item1_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item1_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getFirstItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getFirstItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item1_after_slider)) {
                        echo $modelMainPageContent[0]->item1_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($modelMainPageContent[0]->item2_after_slider) || !empty($modelMainPageContent[0]->item2_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item2_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getSecondItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getSecondItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item2_after_slider)) {
                        echo $modelMainPageContent[0]->item2_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($modelMainPageContent[0]->item3_after_slider) || !empty($modelMainPageContent[0]->item3_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item3_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getThirdItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getThirdItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item3_after_slider)) {
                        echo $modelMainPageContent[0]->item3_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($modelMainPageContent[0]->item4_after_slider) || !empty($modelMainPageContent[0]->item4_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item4_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getFourItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getFourItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item4_after_slider)) {
                        echo $modelMainPageContent[0]->item4_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($modelMainPageContent[0]->item5_after_slider) || !empty($modelMainPageContent[0]->item5_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item5_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getFiveItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getFiveItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item5_after_slider)) {
                        echo $modelMainPageContent[0]->item5_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($modelMainPageContent[0]->item6_after_slider) || !empty($modelMainPageContent[0]->item6_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item6_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getSixItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getSixItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item6_after_slider)) {
                        echo $modelMainPageContent[0]->item6_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($modelMainPageContent[0]->item7_after_slider) || !empty($modelMainPageContent[0]->item7_image_after_slider)) { ?>
            <div class="transfers__item">
                <div class="transfers__img">
                    <?php if (!empty($modelMainPageContent[0]->item7_image_after_slider)) { ?>
                        <picture>
                            <source srcset="<?= $modelMainPageContent[0]->getSevenItemImageAfterSlider() ?>" type="image/webp">
                            <img src="<?= $modelMainPageContent[0]->getSevenItemImageAfterSlider() ?>" alt="Icon">
                        </picture>
                    <?php } ?>
                </div>
                <div class="transfers__text">
                    <?php if (!empty($modelMainPageContent[0]->item7_after_slider)) {
                        echo $modelMainPageContent[0]->item7_after_slider;
                    } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
