<div class="modal mobile-menu-left-modal fade" id="mobile-menu-left" tabindex="-1" role="dialog"
     aria-labelledby="mobile-menu-left" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="logo_section">
                    <a class="logo" href="/">
                        <img class="img-fluid" src="/img/logo-final.png" alt="">
                    </a>

                </div>
                <a type="button" class="back_button_right" data-dismiss="modal" aria-label="Close">
                    <i class="back_right_ico" aria-hidden="true"></i>
                </a>
            </div>
            <div class="modal-body">
                <div class="top_bar_left_section">

                    <div class="top_bar_top_section">

                        <div class="top_contact_info_item">
                            <div class="top_contact_info_item_left">
                                <?php /* TODO: lang select */ ?>
                                <div class="top_bar_column d-none">
                                    <p class="font_s_black">Язык:</p><a href=""><i class="flag-ico"></i></a>
                                </div>
                                <div class="position-relative">
                                    <a href="" class="top_bar_column">
                                        <i class="map_ico"></i>
                                        <p class="font_b_gold"><?= Yii::$app->geo->countryName ?></p>
                                    </a>
                                </div>
                            </div>

                        </div>
                        <div class="top_contact_info_item">
                            <div class="top_contact_info_item_right">
                                <div class="">
                                    <p class="font_s_black">Сегодняшний курс: </p>
                                </div>
                                <?= frontend\widgets\ExchangeRates::widget(); ?>
                            </div>
                        </div>

                        <div class="top_contact_info_item bottom_mob">
                            <div class="top_contact_info_item_left">
                                <a href="mailto:<?= Yii::$app->settings->get('email', 'contact') ?>"
                                   class="top_bar_column">
                                    <i class="email_ico"></i>
                                    <div class="">
                                        <p class="font_s_black">Отправить запрос: </p>
                                        <p class="font_b_gold"><?= Yii::$app->settings->get('email-label', 'contact') ?></p>
                                    </div>
                                    <i class="right_arrow_ico"></i>
                                </a>
                            </div>
                        </div>

                        <div class="top_contact_info_item bottom_mob">
                            <div class="top_contact_info_item_right">
                                <a href="tel:<?= Yii::$app->settings->get('phone', 'contact') ?>"
                                   class="top_bar_column">
                                    <i class="headphone_ico"></i>
                                    <div class="">
                                        <p class="font_s_black">Для турагентов:</p>
                                        <p class="font_b_gold"><?= Yii::$app->settings->get('phone', 'contact') ?></p>
                                    </div>
                                    <i class="right_arrow_ico"></i>
                                </a>

                            </div>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
</div>