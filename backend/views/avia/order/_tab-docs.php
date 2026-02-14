<?php

use common\models\avia\AviaTicketOrder;
use common\models\avia\AviaTicketOrderFiles;
use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model AviaTicketOrder */
/* @var $modelAviaTicketOrderFiles AviaTicketOrderFiles[] */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Добавление файлов',
                'format' => 'raw',
                'value' => function (AviaTicketOrder $model) use ($modelAviaTicketOrderFiles) {
                    $files = [];
                    foreach ($model->aviaTicketOrderFiles as $orderFile) {
                        $downloadLink = 'file-download/?url=' . $orderFile->getOrderPath() . '/' . $orderFile->file;
                        $files[] =
                            $orderFile->title . ' / '
                            . Html::a('Скачать', $downloadLink) . ' '
                            . Html::a(
                                'Удалить',
                                ['avia/order/delete-file', 'id' => $orderFile->id],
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
                    return $files . $this->render('_loadOrderFile', ['modelAviaTicketOrderFiles' => $modelAviaTicketOrderFiles]);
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
                'value' => function (AviaTicketOrder $model) {
                    $docFiles = [];
                    foreach ($model->userDocsFiles as $userDocFile) {
                        $link = Yii::$app->params['frontSite'] . '/userDocs/user-docs/print-file/?id=' . $userDocFile->id;
                        $docFiles[] = $userDocFile->file_name . ' - ' . Html::a('Скачать', $link, ['class' => 'btn btn-success', 'target' => '_blank']);
                    }

                    return implode('<br><br>', $docFiles);
                }
            ],
        ],
    ]) ?>
</div>