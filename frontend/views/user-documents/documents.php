<?php

/* @var $orderId int */
/* @var $orderType string */

/* @var $modelDocs UserDocs */
/* @var $model */

?>

<div class="modal files d-flex" tabindex="-1" role="dialog"
     aria-labelledby="files" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <?= Yii::t('app', 'Все файлы по заказу') ?> - <span
                        style=" background: var(--red-color); color: #ffffff; padding: 6px 12px; border-radius: 15px; font-size: 16px; ">ID <?= $orderId ?></span>
                </h4>
                <button class="btn-close btn-close-modal-documents" type="button" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: scroll;min-height: 30vh;display: flex;flex-direction: column;justify-content: space-between;">
                <table class="table table-border-horizontal">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 100px; padding-left: 0;"><?= Yii::t('app', 'Тип') ?>
                            </th>
                            <th scope="col" style="width: 750px;"><?= Yii::t('app', 'Описание') ?></th>
                            <th scope="col"><?= Yii::t('app', 'Печать') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($orderType == 'tour') { ?>
                            <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
                                <tr>
                                    <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                        <?= Yii::t('app', 'Ваучер') ?>
                                    </th>
                                    <td>

                                    </td>
                                    <td>
                                        <a href="/uploads/vouchers/<?= $orderId ?>/voucher.pdf" target="_blank" data-bs-original-title="" title=""
                                           style=" background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; white-space: nowrap"><?= Yii::t('app', 'Скачать ваучер') ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else if ($orderType == 'visa') { ?>
                            <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
                                <tr>
                                    <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                        <?= Yii::t('app', 'Ваучер') ?>
                                    </th>
                                    <td>

                                    </td>
                                    <td>
                                        <a href="/uploads/visa/vouchers/<?= $orderId ?>/voucher.pdf" target="_blank" data-bs-original-title="" title=""
                                           style=" background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; white-space: nowrap"><?= Yii::t('app', 'Скачать ваучер') ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else if ($orderType == 'transfer') { ?>
                            <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
                                <tr>
                                    <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                        <?= Yii::t('app', 'Ваучер') ?>
                                    </th>
                                    <td>

                                    </td>
                                    <td>
                                        <a href="/uploads/transfer/vouchers/<?= $orderId ?>/voucher.pdf" target="_blank" data-bs-original-title="" title=""
                                           style=" background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; white-space: nowrap"><?= Yii::t('app', 'Скачать ваучер') ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php }  else if ($orderType == 'hotel') { ?>
                            <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
                                <tr>
                                    <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                        <?= Yii::t('app', 'Ваучер') ?>
                                    </th>
                                    <td>

                                    </td>
                                    <td>
                                        <a href="/uploads/hotel/vouchers/<?= $orderId ?>/voucher.pdf" target="_blank" data-bs-original-title="" title=""
                                           style=" background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; white-space: nowrap"><?= Yii::t('app', 'Скачать ваучер') ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else if ($orderType == 'avia') { ?>
                            <?php if (in_array($model->status, [$model::STATUS_PAID, $model::STATUS_DONE])) { ?>
                                <tr>
                                    <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                        <?= Yii::t('app', 'Ваучер') ?>
                                    </th>
                                    <td>

                                    </td>
                                    <td>
                                        <a href="/uploads/avia/vouchers/<?= $orderId ?>/voucher.pdf" target="_blank" data-bs-original-title="" title=""
                                           style=" background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; white-space: nowrap"><?= Yii::t('app', 'Скачать ваучер') ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>

                        <?php if (!empty($modelDocs)) { ?>
                            <?php foreach ($modelDocs as $key => $item) { ?>
                                <tr>
                                    <th style="padding-left: 0; padding-right: 10px; font-weight: 400;">
                                        <?php if (!empty($item->file_name)) { ?>
                                            <?= $item->file_name ?>
                                        <?php } else { ?>
                                            <?= $item->title ?>
                                        <?php } ?>
                                    </th>
                                    <td>
                                        <?php if (!empty($item->file_desc)) { ?>
                                            <?= $item->file_desc ?>
                                        <?php } else { ?>
                                            <?= $item->desc ?>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($item->file_name)) { ?>
                                            <a href="/userDocs/user-docs/print-file/?id=<?= $item->id ?>" target="_blank" data-bs-original-title="" title=""
                                               style=" background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?></a>
                                        <?php } else { ?>
                                                <?php if ($orderType == 'tour') { ?>
                                                    <a href="/uploads/orders/<?= $orderId . '/' . $item->file ?>" target="_blank" data-bs-original-title="" title=""
                                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?></a>
                                                <?php } else if ($orderType == 'visa') { ?>
                                                    <a href="/uploads/visa/order_files/<?= $orderId . '/' . $item->file ?>" target="_blank" data-bs-original-title="" title=""
                                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?></a>
                                                <?php } else if ($orderType == 'transfer') { ?>
                                                    <a href="/uploads/transfer/order_files/<?= $orderId . '/' . $item->file ?>" target="_blank" data-bs-original-title="" title=""
                                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?></a>
                                                <?php } else if ($orderType == 'hotel') { ?>
                                                    <a href="/uploads/hotel/order_files/<?= $orderId . '/' . $item->file ?>" target="_blank" data-bs-original-title="" title=""
                                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?></a>
                                                <?php } else if ($orderType == 'avia') { ?>
                                                     <a href="/uploads/avia/orders/<?= $orderId . '_' . md5($orderId) . '/' . $item->file ?>" target="_blank" data-bs-original-title="" title=""
                                                        style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?></a>
                                                <?php } ?>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>

                        <!-- Инвойсы -->
                        <?php foreach ($model->orderInvoiceAllForPay as $item) { ?>
                            <?php if (empty($item->file)) { continue; } ?>

                            <tr>
                                <th style="padding-left: 0; padding-right: 10px; font-weight: 400;" colspan="2">
                                    <?= Yii::t('app', 'Cчет на оплату') ?> №<?= $item->number ?>
                                </th>
                                <td>
                                    <a href="<?= $item->getFileLink() ?>" target="_blank"
                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php foreach ($model->orderInvoiceAllForPaid as $item) { ?>
                            <?php if (empty($item->file)) { continue; } ?>

                            <tr>
                                <th style="padding-left: 0; padding-right: 10px; font-weight: 400;" colspan="2">
                                    <?= Yii::t('app', 'Чек об оплате') ?> №<?= $item->number ?>
                                </th>
                                <td>
                                    <a href="<?= $item->getFileLink() ?>" target="_blank"
                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "><?= Yii::t('app', 'Напечатать') ?>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (!empty($model->orderAgentReport->status) && $model->orderAgentReport->status === 'approve') { ?>
                            <tr>
                                <th style="padding-left: 0; padding-right: 10px; font-weight: 400;" colspan="2">
                                    <?= Yii::t('app', 'Отчет агента') ?>
                                </th>
                                <td>
                                    <a href="/uploads/agent/reports/<?= $orderId ?>/report.pdf"
                                       target="_blank"
                                       style="white-space: nowrap; background: var(--red-color); color: #ffffff; padding: 6px 18px; border-radius: 15px; font-size: 14px; "
                                    >
                                        <?= Yii::t('app', 'Скачать отчет') ?>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <button class="btn-open-form-documents" data-order_id="<?= $orderId ?>" data-order_type="<?= $orderType ?>" style="background: #39a23d; color: #ffffff; padding: 6px 18px; border-radius: 7px; font-size: 14px; margin-left: auto; display: block; width: 188px; text-align: center; margin-top: 15px;"><?= Yii::t('app', 'Добавить документ') ?></button>
            </div>
        </div>
    </div>
</div>

<div id="model-form-documents"></div>