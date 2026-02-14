<?php

use common\models\FooterContent;
use common\models\Page;

$this->registerCssFile("@web/css/footer.css");

$modelFooter = FooterContent::find()->one();
?>

    <footer data-spollers="420,max" class="footer">
        <?php if (!empty($modelFooter->footer_phone_number) || !empty($modelFooter->footer_email) || !empty($modelFooter->footer_whatsapp_number)) { ?>
            <div class="footer__contacts contacts-footer">
                <div class="contacts-footer__container">
                    <div class="contacts-footer__help">
                        <h4 class="contacts-footer__title"><?= Yii::t('app', 'Нужна помощь?') ?></h4>
                        <p class="contacts-footer__text"><?= Yii::t('app', 'Мы доступны 24/7') ?></p>
                    </div>
                    <ul class="contacts-footer__list">
                        <?php if (!empty($modelFooter->footer_phone_number)) { ?>
                            <li class="contacts-footer__item">
                                <div class="contacts-footer__icon-ibg">
                                    <img src="/img/contacts-icons/phone.svg" alt="icon phone" loading="lazy">
                                </div>
                                <div class="contacts-footer__body">
                                    <p class="contacts-footer__label"><?= Yii::t('app', 'Позвоните нам') ?></p>
                                    <a href="tel:<?= str_replace(' ', '', $modelFooter->footer_phone_number) ?>" class="contacts-footer__link"><?= $modelFooter->footer_phone_number; ?></a>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (!empty($modelFooter->footer_email)) { ?>
                            <li class="contacts-footer__item">
                                <div class="contacts-footer__icon-ibg">
                                    <img src="/img/contacts-icons/mail.svg" alt="icon mail" loading="lazy">
                                </div>
                                <div class="contacts-footer__body">
                                    <p class="contacts-footer__label"><?= Yii::t('app', 'Или напишите нам') ?></p>
                                    <a href="mailto:<?= $modelFooter->footer_email; ?>" class="contacts-footer__link"><?= $modelFooter->footer_email; ?></a>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (!empty($modelFooter->footer_whatsapp_number)) { ?>
                            <li class="contacts-footer__item">
                                <div class="contacts-footer__icon-ibg">
                                    <img src="/img/contacts-icons/viber.svg" alt="icon viber" loading="lazy">
                                </div>
                                <div class="contacts-footer__body">
                                    <p class="contacts-footer__label"><?= Yii::t('app', 'Или напишите нам у WhatsApp') ?></p>
                                    <a href="https://wa.me/<?= str_replace([' ', '+'], '', $modelFooter->footer_whatsapp_number) ?>" class="contacts-footer__link"><?= $modelFooter->footer_whatsapp_number; ?></a>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        <?php } ?>
        <div class="footer__main main-footer">
            <div class="main-footer__container">
                <div class="main-footer__wrapper">
                    <a href="#" class="main-footer__logo logo">
                        <div class="logo__image-ibg footer__logo-main">
                            <?php if (!empty($modelFooter->footer_logo)) { ?>
                                <img src="<?= $modelFooter->getFooterLogo(); ?>" alt="logo" loading="lazy">
                            <?php } ?>
                        </div>
                    </a>
                    <div class="main-footer__column main-footer__column_main">
                        <button class="main-footer__title" type="button" data-spoller><?= Yii::t('app', 'Основное') ?></button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <li class="main-footer__item">
                                    <a class="main-footer__link" href="/about-us"><?= Yii::t('app', 'О нас') ?></a>
                                </li>
                                <li class="main-footer__item">
                                    <a class="main-footer__link" href="/agent"><?= Yii::t('app', 'Агентам') ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_support">
                        <button class="main-footer__title" type="button" data-spoller><?= Yii::t('app', 'Поддержка') ?></button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <li class="main-footer__item">
                                    <a class="main-footer__link actions-header__contacts menu-btn-contacts-popup" href="#"><?= Yii::t('app', 'Связаться с нами') ?></a>
                                </li>
                                <li class="main-footer__item">
                                    <a class="main-footer__link" href="/faq"><?= Yii::t('app', 'Частые вопросы') ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_help">
                        <button class="main-footer__title" type="button" data-spoller><?= Yii::t('app', 'Помощь') ?></button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <?php if (Yii::$app->user->isGuest) { ?>
                                    <li class="main-footer__item">
                                        <a href="site/login" class="main-footer__link btn-open-popup-login"><?= Yii::t('app', 'Вход') ?></a>
                                    </li>
                                    <li class="main-footer__item">
                                        <a href="/site/signup" class="main-footer__link btn-open-popup-registry"><?= Yii::t('app', 'Регистрация') ?></a>
                                    </li>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-open-popup-recover-password" href="#"><?= Yii::t('app', 'Сбросить пароль') ?></a>
                                    </li>
                                <?php } else { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link" href="/user/index"><?= Yii::t('app', 'Мой кабинет') ?></a>
                                    </li>
                                <?php } ?>

                            </ul>
                        </div>
                    </div>
                    <div class="main-footer__column main-footer__column_rules">
                        <button class="main-footer__title" type="button" data-spoller><?= Yii::t('app', 'Правила') ?></button>
                        <div class="main-footer__body">
                            <ul class="main-footer__list">
                                <?php $pageOfferta = Page::find()->where(['slug' => 'offerta'])->one(); ?>
                                <?php if (
                                        ($pageOfferta->is_pdf_content && !empty(trim($pageOfferta->pdf_content)))
                                        || (!$pageOfferta->is_pdf_content && !empty(trim($pageOfferta->content)))
                                ) { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-offerta" target="_blank" href="#">
                                            <?= Yii::t('app', 'Оферта') ?>
                                        </a>
                                    </li>
                                <?php } ?>

                                <?php $pagePrivacyPolicy = Page::find()->where(['slug' => 'privacy-polucy'])->one(); ?>
                                <?php if (
                                        ($pagePrivacyPolicy->is_pdf_content && !empty(trim($pagePrivacyPolicy->pdf_content)))
                                        || (!$pagePrivacyPolicy->is_pdf_content && !empty(trim($pagePrivacyPolicy->content)))
                                ) { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-privacy-polucy" target="_blank" href="#">
                                            <?= Yii::t('app', 'Политика конфиденциальности') ?>
                                        </a>
                                    </li>
                                <?php } ?>

                                <?php $pageRulesUsingSite = Page::find()->where(['slug' => 'rules-using-site'])->one(); ?>
                                <?php if (
                                    ($pageRulesUsingSite->is_pdf_content && !empty(trim($pageRulesUsingSite->pdf_content)))
                                    || (!$pageRulesUsingSite->is_pdf_content && !empty(trim($pageRulesUsingSite->content)))
                                ) { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-rules-using-site" target="_blank" href="#">
                                            <?= Yii::t('app', 'Правилами пользования сайта') ?>
                                        </a>
                                    </li>
                                <?php } ?>

                                <?php $pageTicketRegistration = Page::find()->where(['slug' => 'ticket-registration'])->one(); ?>
                                <?php if (
                                    ($pageTicketRegistration->is_pdf_content && !empty(trim($pageTicketRegistration->pdf_content)))
                                    || (!$pageTicketRegistration->is_pdf_content && !empty(trim($pageTicketRegistration->content)))
                                ) { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-ticket-registration" target="_blank" href="#">
                                            <?= Yii::t('app', 'Условия оформления авиабилета') ?>
                                        </a>
                                    </li>
                                <?php } ?>

                                <?php $pagePartnershipAgreement = Page::find()->where(['slug' => 'partnership-agreement'])->one(); ?>
                                <?php if (
                                    ($pagePartnershipAgreement->is_pdf_content && !empty(trim($pagePartnershipAgreement->pdf_content)))
                                    || (!$pagePartnershipAgreement->is_pdf_content && !empty(trim($pagePartnershipAgreement->content)))
                                ) { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-partnership-agreement" target="_blank" href="#">
                                            <?= Yii::t('app', 'Договор с партнерами и агентами') ?>
                                        </a>
                                    </li>
                                <?php } ?>

                                <?php $pageCardPaymentProcedure = Page::find()->where(['slug' => 'card-payment-procedure'])->one(); ?>
                                <?php if (
                                    ($pageCardPaymentProcedure->is_pdf_content && !empty(trim($pageCardPaymentProcedure->pdf_content)))
                                    || (!$pageCardPaymentProcedure->is_pdf_content && !empty(trim($pageCardPaymentProcedure->content)))
                                ) { ?>
                                    <li class="main-footer__item">
                                        <a class="main-footer__link btn-card-payment-procedure" target="_blank" href="#">
                                            <?= Yii::t('app', 'Процедура оплаты с помощью банковских карт') ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                    <?php if (!empty($modelFooter->footer_youtube) || !empty($modelFooter->footer_telegram) || !empty($modelFooter->footer_instagram) || !empty($modelFooter->footer_whatsapp)) { ?>
                        <div class="main-footer__column main-footer__column_socials">
                            <button class="main-footer__title main-footer__title_hidden" type="button" data-spoller><?= Yii::t('app', 'Соц.сети') ?></button>
                            <div class="main-footer__body">
                                <ul class="main-footer__list">
                                    <?php if (!empty($modelFooter->footer_telegram)) { ?>
                                        <li class="main-footer__item">
                                            <a href="#" class="main-footer__icon-ibg">
                                                <img src="/img/social-icons/telegram-icon.svg" alt="facebook icon" loading="lazy">
                                            </a>
                                            <a class="main-footer__link" href="<?= $modelFooter->footer_telegram ?>" target="_blank">Telegram</a>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($modelFooter->footer_youtube)) { ?>
                                        <li class="main-footer__item">
                                            <a href="#" class="main-footer__icon-ibg">
                                                <img src="/img/social-icons/youtube-icon.svg" alt="facebook icon" loading="lazy">
                                            </a>
                                            <a class="main-footer__link" href="<?= $modelFooter->footer_youtube ?>" target="_blank">Youtube</a>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($modelFooter->footer_facebook)) { ?>
                                        <li class="main-footer__item">
                                            <a href="#" class="main-footer__icon-ibg">
                                                <img src="/img/social-icons/facebook.svg" alt="facebook icon" loading="lazy">
                                            </a>
                                            <a class="main-footer__link" href="<?= $modelFooter->footer_facebook ?>" target="_blank">Facebook</a>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($modelFooter->footer_instagram)) { ?>
                                        <li class="main-footer__item">
                                            <a href="#" class="main-footer__icon-ibg">
                                                <img src="/img/social-icons/instagram.svg" alt="instagram icon" loading="lazy">
                                            </a>
                                            <a class="main-footer__link" href="<?= $modelFooter->footer_instagram ?>" target="_blank">Instagram</a>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($modelFooter->footer_whatsapp)) { ?>
                                        <li class="main-footer__item">
                                            <a href="#" class="main-footer__icon-ibg">
                                                <img src="/img/social-icons/viber.svg" alt="whatsapp icon" loading="lazy">
                                            </a>
                                            <a class="main-footer__link" href="<?= $modelFooter->footer_whatsapp ?>" target="_blank">WhatsApp</a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="main-footer__bottom bottom-footer">
                    <p class="bottom-footer__copyright"><?= date('Y') ?> - <?= Yii::t('app', 'Все права защищены ©') ?> </p>
                    <div class="bottom-footer__payments payments">
                        <div class="payments__item-ibg">
                            <img src="/img/payment/mastercard.svg" alt="mastercard icon" loading="lazy">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/maestro.svg" alt="maestro icon" loading="lazy">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/visa.svg" alt="visa icon" loading="lazy">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/elcart.svg" alt="elcart icon" loading="lazy">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/balance.svg" alt="balance icon" loading="lazy">
                        </div>
                        <div class="payments__item-ibg">
                            <img src="/img/payment/mbank.svg" alt="mbank icon" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

<?= $this->render('partials/popup/privacy-polucy') ?>
<?= $this->render('partials/popup/offer') ?>
<?= $this->render('partials/popup/ticket-registration') ?>
<?= $this->render('partials/popup/partnership-agreement') ?>
<?= $this->render('partials/popup/card-payment-procedure') ?>
<?= $this->render('partials/popup/rules-using-site') ?>