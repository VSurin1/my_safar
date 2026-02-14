<?php

use common\models\order_conversation\OrderConversation;
use Yii;

/* @var $orderId int */
/* @var $isAdmin int */
/* @var $models OrderConversation[] */
/* @var $orderType string */

$userImg = 'img/site/users/avatars/no-photo.png';
if (!empty(Yii::$app->user->identity->userDetail)) {
    $userImg = Yii::$app->user->identity->userDetail->getAvatar()['src'];
}
$userImg =  Yii::$app->params['frontSite'] . '/' . $userImg;
?>

<div class="modal chat show" tabindex="-1" aria-labelledby="chat" style="display: block;display: flex;justify-content: center;align-items: center;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg" style="margin-top: 0;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel" data-order-id="<?= $orderId?>"><?= Yii::t('app', 'Чат по заказу') ?> - <span style=" background: var(--red-color); color: #ffffff; padding: 6px 12px; border-radius: 15px; font-size: 16px; ">ID <?= $orderId ?></span></h4>
                <div class="btn-close" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></div>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col call-chat-body">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="row chat-box" style="height: 570px;">
                                    <!-- Chat right side start-->
                                    <div class="col chat-right-aside">
                                        <!-- chat start-->
                                        <div class="chat">
                                            <div class="chat-history chat-msg-box custom-scrollbar" style="height: 470px; margin-bottom: 0;">
                                                <ul class="order-conversation-messages">
                                                    <?php foreach ($models as $model) { ?>
                                                        <?php if ($model->is_admin) { ?>
                                                            <?= $this->render('chat-admin-item', ['model' => $model]) ?>
                                                        <?php } else { ?>
                                                            <?= $this->render('chat-user-item', ['model' => $model, 'userImg' => $userImg]) ?>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                            <!-- end chat-history-->
                                            <div class="chat-message clearfix">
                                                <div class="row">
                                                    <div class="col-xl-12 d-flex">
                                                        <div class="input-group text-box">
                                                            <input class="form-control input-txt-bx" id="order-conversation-text" type="text" name="message-to-send" placeholder="<?= Yii::t('app', 'Введите сообщение...') ?>" data-bs-original-title="" title="" style="border: 2px solid var(--red-color);">
                                                            <button class="btn-send-message btn btn-primary input-group-text"
                                                                    type="button"
                                                                    data-order_id="<?= $orderId ?>"
                                                                    data-order_type="<?= $orderType ?>"
                                                                    style="height: 50px;background-color: var(--red-color) !important;border-color: var(--red-color) !important;"
                                                            >
                                                                <?= Yii::t('app', 'Отправить') ?>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .chat .modal-content .modal-header .btn-close {
        position: inherit;
        cursor: pointer;
    }
    .chat .modal-header {
        align-items: center;
    }
    .chat .btn-send-message {
        margin-left: -1px;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        font-size: 16px !important;
        font-weight: 500 !important;
        padding: 0.375rem 1.75rem !important;
        color: #fff;
    }
    .chat .modal-dialog {
        width: 920px;
    }

    .chat-box .chat-right-aside .chat .chat-msg-box .message {
        color: #999;
        padding: 20px;
        line-height: 1.9;
        letter-spacing: 1px;
        font-size: 14px;
        margin-bottom: 30px;
        width: 50%;
        position: relative;
    }

    .chat-box .chat-right-aside .chat .chat-msg-box .my-message {
        border: 1px solid #e6edef;
        border-radius: 10px;
        border-top-left-radius: 0;
    }

    .chat-box .chat-right-aside .chat .chat-msg-box .chat-user-img {
        margin-top: -35px;
    }
    .img-30 {
        width: 30px !important;
    }
    .rounded-circle {
        border-radius: 50% !important;
    }
    .float-start {
        float: left !important;
    }
    img, svg {
        vertical-align: middle;
    }
    img {
        border-style: none;
    }

    .chat-box .chat-right-aside .chat .chat-msg-box .message-data {
        margin-bottom: 10px;
    }

    .text-end {
        text-align: right !important;
    }

    .chat-box .chat-right-aside .chat .chat-msg-box .other-message {
        border: 1px solid #e6edef;
        border-radius: 10px;
        border-top-right-radius: 0;
    }
    .chat-box .chat-right-aside .chat .chat-msg-box .message {
        color: #999;
        padding: 20px;
        line-height: 1.9;
        letter-spacing: 1px;
        font-size: 14px;
        margin-bottom: 30px;
        width: 50%;
        position: relative;
    }
    .pull-right {
        float: right;
    }
    .chat-box .chat-right-aside .chat .chat-msg-box .chat-user-img {
        margin-top: -35px;
    }
    ul {
        padding-left: 0px;
        list-style-type: none;
        margin-bottom: 0;
        padding-right: 0px;
    }

    .chat-box .chat-right-aside .chat .chat-message .text-box .input-txt-bx {
        height: 50px;
        border: 2px solid #104050;
        padding-left: 18px;
        font-size: 12px;
        letter-spacing: 1px;
    }
    validation) > :not(:last-child):not(.dropdown-toggle):not(.dropdown-menu), .input-group:not(.has-validation) > .dropdown-toggle:nth-last-child(n + 3) {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .input-group > .form-control, .input-group > .form-select {
        position: relative;
        -webkit-box-flex: 1;
        -ms-flex: 1 1 auto;
        flex: 1 1 auto;
        width: 1%;
        min-width: 0;
    }
    .form-control {
        display: block;
        width: 100%;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        border-radius: 0.25rem;
        -webkit-transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
    }
    .form-control, .form-select {
        background-color: #fff;
        font-size: 14px;
        border-color: #e6edef;
        color: #717171;
    }
    .input-group {
        position: relative;
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        -webkit-box-align: stretch;
        -ms-flex-align: stretch;
        align-items: stretch;
        width: 100%;
    }
    .chat-box .chat-right-aside .chat .chat-message {
        padding: 20px;
        border-top: 1px solid #fafdff;
        position: absolute;
        width: calc(100% - 15px);
        bottom: 0;
    }
    .btn-close {
        -webkit-box-sizing: content-box;
        box-sizing: content-box;
        width: 1em;
        height: 1em;
        padding: 0.25em 0.25em;
        color: #000;
        background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
        border: 0;
        border-radius: 0.25rem;
        opacity: 0.5;
    }
    .modal-header {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-align: start;
        align-items: flex-start;
        -ms-flex-pack: justify;
        justify-content: space-between;
        padding: 1rem 1rem;
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: calc(0.3rem - 1px);
        border-top-right-radius: calc(0.3rem - 1px);
    }
    .chat .modal-content .modal-header .btn-close {
        position: inherit;
        cursor: pointer;
    }
    .modal-title {
        margin-bottom: 0;
        line-height: 1.5;
    }
    .modal-header:before, .modal-header:after {
        content: inherit;
    }
    .chat-box .chat-right-aside .chat .chat-msg-box {
        padding: 20px;
        overflow-y: auto;
        height: 560px;
        margin-bottom: 90px;
    }
    .card {
        position: relative;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: column;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 1px solid rgba(0, 0, 0, 0.125);
        border-radius: 0.25rem;
    }
    .card {
        margin-bottom: 30px;
        border: 1px solid #e6edef;
        -webkit-transition: all 0.3s ease;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
        border-radius: 0;
        background-color: #fff;
        width: 97%;
        margin: 0 auto;
    }
    .main-nav *:not(i), .page-body-wrapper *:not(i) {
        font-family: "Montserrat", sans-serif;
    }
    .modal .modal-body .card {
        -webkit-box-shadow: none !important;
        box-shadow: none !important;
    }
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(68, 102, 242, 0.15);
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 6px #e6edef;
    }
    .float-end {
        float: right !important;
    }
    .chat-box .chat-right-aside .chat .chat-msg-box .message-data-time {
        letter-spacing: 1px;
        font-size: 12px;
        color: #59667a;
        font-weight: 600;
    }
</style>