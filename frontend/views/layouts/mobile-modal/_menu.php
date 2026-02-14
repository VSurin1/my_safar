<?php

use yii\bootstrap4\Html;
use yii\helpers\Url;

?>
<div class="modal mobile-menu-modal fade" id="MobileMenuModal" tabindex="-1" role="dialog" aria-labelledby="MobileMenuModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <a type="button" class="back_button_left" data-dismiss="modal" aria-label="Close">
                    <i class="back_ico" aria-hidden="true"></i>
                </a>
                <div class="top_bar_bot_section">


                    <div class="position-relative d-flex align-items-center main_menu_reg">
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a('<i class="login_black_ico"></i><p class="font_s_black">Вход / Регистрация</p>', ['site/login'], ['class' => 'top_bar_column reg_section']) ?>
                        <?php else: ?>
                            <?= Html::a('<i class="loginon_ico"></i><p class="font_s_black">Кабинет</p>', ['user/requests'], ['class' => 'top_bar_column reg_section']) ?>
                        <?php endif; ?>
                    </div>
                    <div class="main_menu">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['/site/index']) ?>">Главная</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['/promotion/index']) ?>">Акции</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['/page/view', 'slug' => 'for-agencies']) ?>">Агентствам</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Url::to(['/page/view', 'slug' => 'about']) ?>">О компани</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>