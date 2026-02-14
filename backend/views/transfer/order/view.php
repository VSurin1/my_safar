<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\transfer\TransferOrder;
use common\models\transfer\TransferOrderFile;
use common\models\service\AdditionalService;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferOrder */
/* @var $modelTransferOrderFile TransferOrderFile */
/* @var $modelAdditionalService AdditionalService */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заказы на трансфер', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="transfer-order-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($model->status == TransferOrder::STATUS_WAIT_MODERATOR): ?>
        <p>
            <?= Html::a('Подтвердить', ['transfer/order/confirm', 'id' => $model->id], [
                'class' => 'btn btn-primary e-prevent-default',
                'data' => [
                    'confirm' => 'Вы уверены что хотите подтвердить бронь?',
                    'method' => 'post',
                ],
            ]) ?>
            <?= Html::button('Удалить', ['class' => 'btn btn-danger', 'id' => 'btn-prompt_admin-delete-transfer-order']) ?>
        </p>
    <?php elseif ($model->status == TransferOrder::STATUS_CONFIRMED): ?>
        <p>
            <?= Html::a('Заказ оплачен', ['transfer/order/paid', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Вы уверены что хотите пометить заказ на трансфер как оплаченный?',
                    'method' => 'post',
                ],
            ]); ?>
        </p>
    <?php elseif ($model->status == TransferOrder::STATUS_PAID): ?>
        <p>
            <?= Html::a('Заказ выполнен', ['transfer/order/done', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Вы уверены что хотите пометить заказ на трансфер как выполненный?',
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
               data-order_id="<?= $model->id ?>" data-order_type="transfer" data-toggle="tab" href="#link-chat" role="tab"
            >
                Чат
                <?php $countAdminMessages = \common\models\order_conversation\OrderConversation::countUserMessages($model->id, 'transfer');  ?>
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
                    'modelTransferOrderFile' => $modelTransferOrderFile,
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
                    'modelTransferOrderFile' => $modelTransferOrderFile,
                ])
            ?>
        </div>
    </div>
</div>

<?php

$security = Yii::$app->security;
$trueToken = Yii::$app->request->csrfToken;

$js = <<< JS
$("#btn-prompt_admin-delete-transfer-order").on("click", function() {
    krajeeDialog.prompt({label:'Вы уверены что хотите отменить бронь?', placeholder:'Причина удаления заявки'}, function (result) {
        if (result) {
            $.ajax({
                url: "/transfer/order/ajax-cancel/?id=$model->id", 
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