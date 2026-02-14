<?php

use common\models\Messages;
use common\models\User;
use yii\widgets\ActiveForm;
use frontend\assets\UserProfileSettingsAsset;

UserProfileSettingsAsset::register($this);

/* @var Messages[] $modelMessages */
/* @var Messages $model */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Чат';

?>

<div class="content-header"></div>

<div class="page-wrapper" id="pageWrapper">
    <div class="page-body-wrapper horizontal-menu">
      <div class="page-body">
        <div class="container-fluid">
          <div class="page-header">
            <div class="row">
              <div class="col-sm-6">
                <h3>Поддержка</h3>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/">Главная</a></li>
                  <li class="breadcrumb-item active">Чаты</li>
                </ol>
              </div>
              <div class="col-sm-6">
                <!-- Bookmark Start-->
                <div class="bookmark">
                  <ul>
                    <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top"
                        title="" data-original-title="Tables"><i data-feather="inbox"></i></a></li>
                    <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top"
                        title="" data-original-title="Chat"><i data-feather="message-square"></i></a></li>
                    <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top"
                        title="" data-original-title="Icons"><i data-feather="command"></i></a></li>
                    <li><a href="javascript:void(0)" data-container="body" data-bs-toggle="popover" data-placement="top"
                        title="" data-original-title="Learning"><i data-feather="layers"></i></a></li>
                  </ul>
                </div>
                <!-- Bookmark Ends-->
              </div>
            </div>
          </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
          <div class="row">
            <div class="col call-chat-sidebar">
              <div class="card">
                <div class="card-body chat-body">
                  <div class="chat-box">
                    <!-- Chat left side Start-->
                    <div class="chat-left-aside">
                      <div class="media"><img class="rounded-circle user-image"
                          src="<?= Yii::getAlias('@web') ?>/img/dashboard/Support.png" alt="">
                        <div class="media-body">
                          <div class="about">
                            <div class="name f-w-600">Поддержка</div>
                            <div class="status">Safar Travel</div>
                          </div>
                        </div>
                      </div>
                      <div class="people-list" id="people-list">
                        <div class="search">
                        </div>
                      </div>
                    </div>
                    <!-- Chat left side Ends-->
                  </div>
                </div>
              </div>
            </div>
            <div class="col call-chat-body">
              <div class="card">
                <div class="card-body p-0">
                  <div class="row chat-box">
                    <!-- Chat right side start-->
                    <div class="col chat-right-aside">
                      <!-- chat start-->
                      <div class="chat">
                        <!-- chat-header start-->
                          <?php if ($user->img) { ?>
                              <div class="media chat-header clearfix"><img class="rounded-circle"
                              src="<?= Yii::getAlias('@frontend') . '/web/uploads/users/' . $user->img ?>" alt="">
                          <?php } else { ?>
                              <div class="media chat-header clearfix"><img class="rounded-circle"
                              src="<?= Yii::getAlias('@web') . '/img/no-photo.png' ?>" alt="">
                          <?php } ?>
                          <div class="media-body">
                            <div class="about">
                              <div class="name"><?= Yii::$app->user->identity->isAgent()
                                ? Yii::$app->user->identity->agentContact->legal_name
                                : Yii::$app->user->identity->userDetail->full_name ?></div>
                                <div class="status digits">
                                <?php if (Yii::$app->user->identity->isAgent()) { ?>
                                    Агент
                                <?php } else if (Yii::$app->user->identity->isAdmin()) { ?>
                                    Админ
                                <?php } else { ?>
                                    Турист
                                <?php } ?>   
                                </div>
                              </div>
                            </div>
                        </div>
                        <!-- chat-header end-->
                        <div class="chat-history chat-msg-box custom-scrollbar">
                          <ul>
                            <?php foreach ($modelMessages as $modelMessage) { ?>
                              <?php $typePosition = ($modelMessage->user_id == $modelMessage->author_id) ? 'pull-right' : ''; ?>
                              <?php $classMessage = ($modelMessage->user_id == $modelMessage->author_id) ? 'my-message' : 'other-message'; ?>
                                <li class="clearfix">
                                    <div class="message <?= $classMessage ?> <?= $typePosition ?>">
                                      <?php if ($modelMessage->user_id == $modelMessage->author_id) { ?>
                                        <?php if ($user->img) { ?>
                                            <img class="rounded-circle float-right chat-user-img img-30"
                                            src="<?= Yii::getAlias('@frontend') . '/web/uploads/users/' . $user->img ?>" alt="">
                                        <?php } else { ?>
                                            <img class="rounded-circle float-right chat-user-img img-30"
                                            src="<?= Yii::getAlias('@web') . '/img/no-photo.png' ?>" alt="">
                                        <?php } ?>
                                      <?php } else { ?>
                                        <img class="rounded-circle float-left chat-user-img img-30"
                                        src="<?= Yii::getAlias('@web') ?>/img/dashboard/Support.png" alt="">
                                      <?php } ?>
                                        <div class="message-data text-end"><span class="message-data-time"><?= Yii::$app->formatter->asDatetime($modelMessage->created_at, 'php:H:i') ?></span></div>
                                        <?= $modelMessage->text ?>
                                    </div>
                                </li>
                            <?php } ?>
                          </ul>
                        </div>
                        <!-- end chat-history-->
                        <div class="chat-message clearfix">
                          <div class="row">
                            <div class="col-xl-12 d-flex">
                              <div class="input-group text-box">
                              <?php $form = ActiveForm::begin(); ?>
                                    <?= $form->field($model, 'text')->textInput(['id' => 'message-to-send', 'class' => 'form-control input-txt-bx', 'placeholder' => 'Введите сообщение...'])->label(false); ?>
                                        <button type="submit" class="btn btn-primary input-group-text">Отправить</button>
                                <?php ActiveForm::end(); ?>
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

#w0 {
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -webkit-box-align: stretch;
    -ms-flex-align: stretch;
    align-items: stretch;
    width: 100%;
}

.field-message-to-send {
    -webkit-box-flex: 1;
    -ms-flex: 1 1 auto;
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
    margin: 0;
}

#message-to-send {
  font-family: 'Montserrat', sans-serif;
}

.btn {
  font-family: 'Montserrat', sans-serif;
  color: #fff;
}

</style>
