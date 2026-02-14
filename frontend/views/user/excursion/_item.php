<?php

use common\models\ExcursionRequest;

/** @var $this View */
/** @var $model ExcursionRequest */

/** @var $userBalance float */

use common\models\Order;
use common\components\payments\freedompay\FreedomPay;
use yii\web\View;
use yii\bootstrap4\Html;

$excursionPrice = $model->excursion->getPriceByDate($model->date);

$freedomPay = new FreedomPay([
    'baseUrl' => \Yii::$app->params['frontSite'] . '/user/excursions/?id=' . $model->id . '&type=' . \common\models\UserTransaction::TYPE_FREEDOM_PAY_EXCURSION . '&1=1',
    'amount' => $excursionPrice,
    'userPhone' => !empty(Yii::$app->user->identity->userDetail->phone) ? Yii::$app->user->identity->userDetail->phone : '',
    'email' => !empty(Yii::$app->user->identity->email) ? Yii::$app->user->identity->email : '',
    'orderId' => $model->id,
    'description' => 'Оплата экскурсии',
]);
?>
<tr>
  <td>
    <span>
      <h6><?= $model->id ?></h6>
    </span>
  </td>
  <td style='position: relative;'>
    <img src="../../uploads/excursion/<?= $model->excursion_id ?>/<?= $model->excursion->image ?>" alt="dubai">
    <span class="badge badge-primary bg-info"
      style="position: absolute;left: 11px;color: #ffffff;margin-left: 3px;font-size: 14px;font-weight: 500;padding: 6px 15px;background-color: #2575bf !important;border-radius: 0px;"><?= Yii::$app->formatter->asDate($model->date, 'php:d.m.Y') ?></span>
  </td>
  <td>
    <span>
      <h6><?= $model->excursion->title ?></h6>
    </span>
  </td>
  <td>
      $<?= $model->excursion->getPriceByDate($model->date) ?>

      <?php if ($model->excursion->getDiscount()) { ?>
          <?= '<br>Скидка ' . $model->excursion->getDiscount(true) ?>
      <?php } ?>
  </td>
  <td>
    <?php if ($model->status === $model::STATUS_WAIT_PAID) { ?>
        <div class="btn-warning"
             style=" display: inline-block; padding: 3px 10px; border-radius: 3px; "> <?= $model->getStatuses() ?>
        </div>
    <?php } elseif (in_array($model->status, [$model::STATUS_DONE, $model::STATUS_PAID])) { ?>
        <div class="btn-success"
             style=" display: inline-block; padding: 3px 10px; border-radius: 3px; "> <?= $model->getStatuses() ?>
        </div>
    <?php } else { ?>
        <div class="btn-secondary"
             style=" display: inline-block; padding: 3px 10px; border-radius: 3px; "> <?= $model->getStatuses() ?>
        </div>
    <?php } ?>
  </td>
  <td>
  <?php if ($model->status === $model::STATUS_WAIT_PAID) { ?>
        <?php if ($userBalance >= $excursionPrice) {  ?>
          <?= Html::a('<span class="icon-money" style="color: #ffffff;"></span>Оплатить с баланса', ['/user/excursions', 'id' => $model->id], [
              'class' => 'btn btn-primary btn-lg',
              'style' => 'display: flex; align-items: center; margin: 1px 0px; margin-bottom: 3px; width: 174px; padding-top: 8px; padding-bottom: 8px;',
          ]) ?>
        <?php } ?>
        <?php if (Yii::$app->user->identity && !Yii::$app->user->identity->isSubAgent()) { ?>
          <?= $freedomPay->buttonPay([
              'name' => '<span class="icon-credit-card" style="color: #ffffff; margin-right: 5px;"></span>Оплатить картой',
              'class' => 'btn btn-primary btn-lg btnPay',
          ]) ?>
        <?php } ?>
  <?php } ?>

<?php if (in_array($model->status, [ExcursionRequest::STATUS_PAID, ExcursionRequest::STATUS_DONE])) { ?>

    <a href="/uploads/excursion/vouchers/<?= $model->id ?>/voucher.pdf" class="btn btn-primary btn-lg example-popover"
        style="display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;font-size: 12px; padding: 12px 12px;"
        data-bs-trigger="hover" data-container="body" data-bs-toggle="popover"
        data-bs-placement="bottom" title="Полезно знать" data-offset="-20px -20px"
        data-bs-content="Ваучер так же был отправлен на вашу почту"
    >
            <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>Скачать ваучер
    </a>

<?php } ?>

  <?php if ($model->status === $model::STATUS_DONE) { ?>
    <button type="button" class="btn btn-primary btn-lg example-popover"
      style=" display: flex; align-items: center; margin: 1px 0px; margin-bottom: 5px; width: 174px; padding-top: 8px; padding-bottom: 8px;"
      data-bs-trigger="hover" data-container="body" data-bs-toggle="popover"
      data-bs-placement="bottom" title="Полезно знать" data-offset="-20px -20px"
      data-bs-content="Ваучер так же был отправлен на вашу почту">
      <span class="icon-import" style="color: #ffffff;margin-right: 5px;"></span>Скачать
      ваучер</button>
  <?php } ?>

  <?php if ($model->status === $model::STATUS_WAIT_MODERATOR) { ?>
    <span class="example-popover" data-bs-trigger="hover" data-container="body"
      data-bs-toggle="popover" data-bs-placement="bottom" title="Полезно знать"
      data-offset="-20px -20px" data-bs-content="Обычно проверка занимает до 1 часа">На
      проверке...</span>
      <div class="project-status mt-4 example-popover" data-bs-trigger="hover"
        data-container="body" data-bs-toggle="popover" data-bs-placement="bottom"
        title="Полезно знать" data-offset="-20px -20px"
        data-bs-content="Обычно проверка занимает до 1 часа">
        <div class="media mb-0">
      </div>
      <div class="progress" style="height: 5px">
        <div class="progress-bar-animated bg-primary progress-bar-striped" role="progressbar"
          style="width: 70%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">
        </div>
      </div>
  <?php } ?>

  <button class="btn-open-documents" data-order_id="<?= $model->id ?>" data-order_type="excursion">Документы</button>
  </td>
</tr>

<style>
    .order-table .order-row .order-col {
        display: inherit;
    }

    .btn {
      font-size: 12px;
      padding: 12px 12px;
    }
</style>
