<?php

use common\models\Order;
use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\service\AdditionalService;

/* @var $this yii\web\View */
/* @var $model common\models\Order */
/* @var $modelOrderFile common\models\OrderFile */
/* @var $modelAdditionalService AdditionalService */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Добавление файлов',
                'format' => 'raw',
                'value' => function (Order $model) use ($modelOrderFile) {
                    $files = [];
                    foreach ($model->orderFiles as $key => $orderFile) {
                        $downloadLink = 'file-download/?url=../../frontend/web/uploads/orders/' . $model->id . '/' . $orderFile->file;
                        $files[] =
                            $orderFile->title . ' / '
                            . Html::a('Скачать', $downloadLink) . ' '
                            . Html::a(
                                'Удалить',
                                ['order/delete-file', 'id' => $orderFile->id],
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
                    return $files . $this->render('_loadOrderFile', ['modelOrderFile' => $modelOrderFile]);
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
                'value' => function (Order $model) {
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