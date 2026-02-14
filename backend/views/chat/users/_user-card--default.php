<?php

use yii\helpers\Html;
use common\models\chat\ChatDepartment;

/* @var $modelChat common\models\chat\Chat */
?>

<div class="chat-users-card">
    <div class="chat-users-card--content">
        <div class="chat-users-card__row">
            <div class="chat-users-type">
                <?= $modelChat->user->isAgent() ? 'Агент' : '' ?>
            </div>
            <?php if ($modelChat->countChatMessages) { ?>
                Сообщений: <?= $modelChat->countChatMessages?>
            <?php } ?>
        </div>
        <div class="d-flex justify-content-between">
            <div class="chat-users-card__col">
                <div class="chat-users-name"><?= $modelChat->user->userDetail->full_name ?></div>
                <div class="chat-users-attribute"><span>Баланс:</span> <?= $modelChat->user->currencyBalance ?></div>
                <div class="chat-users-attribute"><span>Заказов:</span> <?= $modelChat->user->countOrders ?></div>
                <div class="chat-users-attribute"><span>Обращений:</span> <?= $modelChat->count ?></div>
                <div class="chat-users-attribute"><span>Почта:</span> <?= $modelChat->user->email ?></div>
                <div class="chat-users-attribute"><span>Телефон:</span> <?= $modelChat->user->userDetail->phone ?></div>
                <div class="chat-users-attribute">
                    <span>Дата регистрации:</span>
                    <?= Yii::$app->formatter->asDate($modelChat->user->created_at, 'php:M d, Y h:i') ?>
                </div>
            </div>
            <?php if(!empty($modelChat->user->userDetail->img)) { ?>
                <div class="chat-users-card__col chat-users-card__image">
                    <img src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= $modelChat->user->userDetail->img ?>" />
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="chat-users-card-footer">
        <?php if ($modelChat->chatDepartment->id !== ChatDepartment::FOLDER_TRASH_ID) { ?>
            <?= Html::a(
                '<img src="/img/icons/person.png" /><span>Удалить чат</span>',
                ['chat/users/chat-delete', 'chatId' => $modelChat->id],
                [
                    'data-method' => 'post',
                    'data-confirm' => 'Вы уверены что хотите удалить чат?',
                    'class' => 'chat-users-card__bg-danger'
                ]
            ) ?>
        <?php } else {
            echo '<div></div>';
        } ?>

        <?= Html::a(
            '<img src="/img/icons/person.png" /><span>Перейти к чату</span>',
            ['chat/users/view', 'chatId' => $modelChat->id]
        ) ?>
    </div>
</div>