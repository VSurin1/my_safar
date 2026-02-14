<?php
$user = Yii::$app->user->identity;

if (!empty($user)) {
    $noTelegram = empty($user->telegram) || (!empty($user->telegram) && empty($user->telegram_id));
    $noWhatsApp = empty($user->whats_app) || (!empty($user->whats_app) && !empty($user->telegram) && empty($user->telegram_id));

    if ($noTelegram && $noWhatsApp) {
        ?>
        <div class="verification-information" style=" background: hsl(0deg 100% 96.2%); color: #262626; font-weight: 500; padding: 12px; padding-left: 14px; border-left: 7px solid var(--red-color); margin-top: -18px; margin-bottom: 15px; font-size: 14px; ">
            Мы заметили, что вы ещё не подтвердили свой профиль. Пожалуйста, укажите ваш номер в Telegram или WhatsApp, чтобы мы могли завершить верификацию аккаунта.
            <a href="/user/settings/" style="color: var(--red-color);font-weight: 600;font-size: 14px;">Указать сейчас</a>
        </div>
        <?php
    }
}
