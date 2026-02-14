<?php

use backend\assets\ManagerAsset;
use backend\assets\SupportMessengerAsset;
use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $type int */

ManagerAsset::register($this);
SupportMessengerAsset::register($this);

$this->registerCssFile("@web/css/support/style.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);

$this->title = 'Сообщения';
$this->params['breadcrumbs'][] = $this->title;
$filteredArray = array_filter($messages, function($message) {
    return $message['admin_id'] == $message['author_id'];
});
?>

<div class="messenger-index">
    <h1 class="main-title"><?= Html::encode($this->title) ?></h1>

    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit"></i>
                Чат
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-3">
                    <div class="card card-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-info">
                            <h3 class="widget-user-username"><?= $filteredArray[0]['admin']['name'] ?></h3>
                            <h5 class="widget-user-desc">Поддержка</h5>
                        </div>
                        <div class="widget-user-image">
                            <img class="img-circle elevation-2" src="<?= Yii::getAlias('@web') ?>/img/message/support.png" alt="User Avatar">
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-sm-6 border-right">
                                    <div class="description-block">
                                        <h5 class="description-header">Премиум</h5>
                                        <span class="description-text">Аккаунт</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-6">
                                    <div class="description-block">
                                        <h5 class="description-header">Активная</h5>
                                        <span class="description-text">Подписка</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                            </div>
                            <!-- /.row -->
                        </div>
                    </div>
                </div>
                <div class="col-sm-9">
                    <div class="card card-prirary cardutline direct-chat direct-chat-primary">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <!-- Conversations are loaded here -->
                            <div class="direct-chat-messages" style="height: 400px;">
                                <?= $this->render('_list-message', compact('messages')) ?>
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <div class="input-group">
                                <input type="text" name="message" placeholder="Текст сообщения ..."
                                       class="form-control message-input">
                                <span class="input-group-append">
                                  <button type="submit" class="btn btn-primary btn-from-send-message">Отправить</button>
                                </span>
                            </div>

                            <input type="hidden" id="messenger-user_email" value="<?= Yii::$app->user->identity->email ?>">
                        </div>
                        <!-- /.card-footer-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>