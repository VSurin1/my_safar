<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\transfer\TransferOrder;
use common\models\transfer\TransferOrderFile;

/* @var $this yii\web\View */
/* @var $model common\models\transfer\TransferOrder */
/* @var $modelTransferOrderFile TransferOrderFile */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Добавление файлов',
                'format' => 'raw',
                'value' => function (TransferOrder $model) use ($modelTransferOrderFile) {
                    $files = [];
                    foreach ($model->transferOrderFiles as $key => $transferOrderFiles) {
                        $downloadLink = '/order/file-download/?url=' . $modelTransferOrderFile::FILE_ORDER_PATH . $model->id . '/' . $transferOrderFiles->file;
                        $files[] =
                            $transferOrderFiles->title . ' / '
                            . Html::a('Скачать', $downloadLink) . ' '
                            . Html::a(
                                'Удалить',
                                ['transfer/order/delete-transfer-order-file', 'id' => $transferOrderFiles->id],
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
                    return $files . $this->render('_loadTransferOrderFile', ['modelTransferOrderFile' => $modelTransferOrderFile]);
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
                'value' => function (TransferOrder $model) {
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