<?php

use common\models\Order;
use yii\helpers\Html;
use common\models\service\AdditionalService;

/* @var $this yii\web\View */
/* @var $model common\models\Order */
/* @var $modelOrderFile common\models\OrderFile */
/* @var $modelOrderNote common\models\OrderNote */
/* @var $modelAdditionalService AdditionalService */

$this->title = 'Заявка #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if ($model->status == Order::STATUS_WAIT_MODERATOR): ?>
        <p>
            <?= Html::a('Подтвердить', ['order/confirm', 'id' => $model->id], [
                'class' => 'btn btn-primary',
                'data' => [
                    'confirm' => 'Вы уверены что хотите подтвердить бронь?',
                    'method' => 'post',
                ],
            ]) ?>
            <?= Html::button('Удалить', ['class' => 'btn btn-danger', 'id' => 'btn-prompt_admin-delete-tour']) ?>
        </p>
    <?php elseif ($model->status == Order::STATUS_CONFIRMED): ?>
        <p>
            <?= Html::a('Заказ оплачен', ['order/paid', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Вы уверены что хотите пометить заказ как оплаченный?',
                    'method' => 'post',
                ],
            ]); ?>
        </p>
    <?php elseif ($model->status == Order::STATUS_PAID): ?>
        <p>
            <?= Html::a('Заказ выполнен', ['order/done', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Вы уверены что хотите пометить заказ как выполненный?',
                    'method' => 'post',
                ],
            ]); ?>
        </p>
    <?php endif; ?>

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item active">
            <a class="nav-link" data-toggle="tab" href="#link-main_info" role="tab">Основная информация</a>
        </li>
        <li class="nav-item">
            <a class="nav-link btn-open-admin-order-conversations"
               data-order_id="<?= $model->id ?>" data-order_type="tour" data-toggle="tab" href="#link-chat" role="tab"
            >
                Чат
                <?php $countAdminMessages = \common\models\order_conversation\OrderConversation::countUserMessages($model->id, 'tour');  ?>
                <?php if ($countAdminMessages) { ?>
                    <span class="count-order-message-user" style="position: absolute; right: -5px; top: -8px; background: red; border-radius: 50%; width: 20px; height: 20px; text-align: center; color: white;">
                        <?= $countAdminMessages ?>
                    </span>
                <?php } ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#link-docs" role="tab">Документы</a>
        </li>
    </ul>

    <div class="tab-content mt-3 mb-5">
        <div class="tab-pane fade active in" id="link-main_info" role="tabpanel">
            <?=
                $this->render('_tab-main-information', [
                    'model' => $model,
                    'modelOrderFile' => $modelOrderFile,
                    'modelAdditionalService' => $modelAdditionalService,
                ])
            ?>
        </div>
        <div class="tab-pane fade" id="link-chat" role="tabpanel">
            <div id="model-order-conversations"></div>
        </div>
        <div class="tab-pane fade" id="link-docs" role="tabpanel">
            <?=
                $this->render('_tab-docs', [
                    'model' => $model,
                    'modelOrderFile' => $modelOrderFile,
                    'modelAdditionalService' => $modelAdditionalService,
                ])
            ?>
        </div>
    </div>
</div>

<?php

$security = Yii::$app->security;
$trueToken = Yii::$app->request->csrfToken;

$js = <<< JS
$("#btn-prompt_admin-delete-tour").on("click", function() {
    krajeeDialog.prompt({label:'Вы уверены что хотите отменить бронь?', placeholder:'Причина удаления заявки'}, function (result) {
        if (result) {
            $.ajax({
                url: "/order/ajax-cancel/?id=$model->id", 
                method: "POST",            
                data: {"msg": result, "_csrf-backend": '$trueToken'},                 
                success: function (data) {
                    window.location = data;
                }
            });
        } 
    });
});
JS;

$this->registerJs($js);