<?php

use backend\assets\ManagerAsset;
use common\models\chat\Chat;
use common\models\chat\ChatMessage;
use common\models\UserTransaction;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/* @var $type int */
/* @var $modelChat Chat|bool */
/* @var $modelChatMessage ChatMessage */

ManagerAsset::register($this);
$this->title = 'Чат';
?>

<h1 class="manager_h1">Страница менеджера</h1>

<div class="manager">
    <div>
        <div class="manager-sidebar manager__border manager-bg--white">
            <?php if(!empty($modelChat->user->userDetail->img)) { ?>
                <div class="manager-sidebar__image">
                    <img src="<?= Yii::$app->params['frontSite'] ?>/uploads/users/<?= $modelChat->user->userDetail->img ?>" />
                </div>
            <?php } ?>
            <div class="title"><?= $modelChat->user->userDetail->full_name ?></div>
            <div class="users-type">
                <?= $modelChat->user->isAgent() ? 'Агент' : '' ?>
            </div>
            <div class="manager-sidebar__attributes">
                <div>
                    <div>Заказов</div>
                    <div><?= $modelChat->user->countOrders ?></div>
                </div>
                <div>
                    <div>Баланс</div>
                    <div><?= $modelChat->user->currencyBalance ?></div>
                </div>
                <div>
                    <div>Обращений</div>
                    <div><?= $modelChat->count ?></div>
                </div>
            </div>
        </div>
        <div class="manager-sidebar__buttons">
            <?= Html::tag(
                'span',
                'Пополнить баланс',
                [
                    'class' => 'manager-sidebar-btn manager-sidebar-btn--green',
                    'data-toggle' => 'modal',
                    'data-target' => '#modal-sm',
                ]
            ) ?>
            <a href="/order/pilgrimage?Order%5Bemail%5D=<?= $modelChat->user->email ?>" class="manager-sidebar-btn manager-sidebar-btn--blue" target="_blank">Перейти к заказам</a>
            <?= Html::a(
                'Завершить чат',
                ['chat/users/chat-close', 'id' => $modelChat->id],
                [
                    'data-method' => 'post',
                    'data-confirm' => 'Вы уверены что хотите завершить чат?',
                    'class' => 'manager-sidebar-btn manager-sidebar-btn--dark-blue'
                ]
            ) ?>
            <?php if($modelChat->user->status === $modelChat->user::STATUS_DELETED) { ?>
                <?= Html::a(
                    'Разблокировать пользователя',
                    ['chat/users/unban', 'id' => $modelChat->id],
                    [
                        'title' => 'Заблокировать',
                        'data-method' => 'post',
                        'data-confirm' => 'Вы уверены что хотите разблокировать этого пользователя?',
                        'class' => 'manager-sidebar-btn manager-sidebar-btn__lock manager-sidebar-btn--red'
                    ]
                ) ?>
            <?php } else { ?>
                <?= Html::a(
                    'Заблокировать пользователя',
                    ['chat/users/ban', 'id' => $modelChat->id],
                    [
                        'title' => 'Заблокировать',
                        'data-method' => 'post',
                        'data-confirm' => 'Вы уверены что хотите заблокировать этого пользователя?',
                        'class' => 'manager-sidebar-btn manager-sidebar-btn__lock manager-sidebar-btn--red'
                    ]
                ) ?>
            <?php } ?>
        </div>
    </div>
    <div>
        <div class="manager-chat manager__border manager-bg--white">
            <div class="manager-chat__title manager-chat__content">
                <span>Диалог с <?= $modelChat->user->userDetail->full_name ?></span>
                <div class="manager-chat__count"><?= count($modelChat->chatMessages) ?></div>
            </div>
            <div class="manager-chat__content manager-chat__content-message manager-chat-user">
                <?php foreach ($modelChat->chatMessages as $chatMessage) { ?>
                    <?= $this->render('_view-message', [
                        'chatMessage' => $chatMessage,
                        'right' => $modelChat->chatDepartment->manager_id === $chatMessage->creator_id,
                    ]) ?>
                <?php } ?>
            </div>
            <div class="manager-chat__footer">
                <div class="manager-chat__field-text" contenteditable="true"></div>
                <div class="manager-chat__field-btn">
                    <img src="/img/icons/btn-message-send.png" class="manager-chat__field-btn-send">
                </div>
            </div>
        </div>
    </div>
</div>

<?php $form = ActiveForm::begin(['options' => ['class' => 'form-manager-message']]); ?>
    <?= $form->field($modelChatMessage, 'creator_id')->textInput(['maxlength' => true]) ?>
    <?= $form->field($modelChatMessage, 'chat_id')->textInput(['maxlength' => true]) ?>
    <?= $form->field($modelChatMessage, 'message')->textInput(['id' => 'chat-message__message', 'maxlength' => true]) ?>
<?php ActiveForm::end(); ?>

<?= $this->render('@backend/views/user/_form_top_up_balance', ['modelUserTransaction' => new UserTransaction()]) ?>
