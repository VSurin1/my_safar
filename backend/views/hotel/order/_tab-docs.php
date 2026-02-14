<?php

use common\models\hotel\HotelOrder;
use common\models\hotel\HotelOrderFile;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\hotel\HotelOrder */
/* @var $modelHotelOrderFile HotelOrderFile */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Добавление файлов',
                'format' => 'raw',
                'value' => function (HotelOrder $model) use ($modelHotelOrderFile) {
                    $files = [];
                    foreach ($model->hotelOrderFiles as $key => $hotelOrderFiles) {
                        $downloadLink = '/order/file-download/?url=' . $modelHotelOrderFile::FILE_ORDER_PATH . $model->id . '/' . $hotelOrderFiles->file;
                        $files[] =
                            $hotelOrderFiles->title . ' / '
                            . Html::a('Скачать', $downloadLink) . ' '
                            . Html::a(
                                'Удалить',
                                ['hotel/order/delete-hotel-order-file', 'id' => $hotelOrderFiles->id],
                                [
                                    'class' => 'text-danger',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Вы уверены, что хотите удалить этот элемент?'
                                ]
                            )
                        ;
                    }

                    $files = implode('<br>', $files);
                    $files .= !empty($files) ? '<br><br>' : '';
                    return $files . $this->render('_loadHotelOrderFile', ['modelHotelOrderFile' => $modelHotelOrderFile]);
                }
            ],
        ],
    ]) ?>
</div>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Документы из пользовательской админки',
                'format' => 'raw',
                'value' => function (HotelOrder $model) {
                    $docFiles = [];
                    foreach ($model->userDocsFiles as $key => $userDocFile) {
                        $link = Yii::$app->params['frontSite'] . '/userDocs/user-docs/print-file/?id=' . $userDocFile->id;
                        $docFiles[] = $userDocFile->file_name . ' - ' . Html::a('Скачать', $link, ['class' => 'btn btn-success', 'target' => '_blank']);
                    }
                    $docFiles = implode('<br><br>', $docFiles);
                    return $docFiles;
                }
            ],
        ],
    ]) ?>
</div>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Ваучер',
                'format' => 'raw',
                'visible' => in_array($model->status, [HotelOrder::STATUS_PAID, HotelOrder::STATUS_DONE]),
                'value' => function (HotelOrder $model) {
                    $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/hotel/vouchers/$model->id/voucher.pdf";
                    return Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;']);
                }
            ],
        ],
    ]) ?>
</div>