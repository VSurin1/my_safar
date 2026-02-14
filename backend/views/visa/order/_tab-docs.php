<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\visa\VisaOrder;
use common\models\visa\VisaOrderFile;

/* @var $this yii\web\View */
/* @var $model common\models\visa\VisaOrder */
/* @var $modelVisaOrderFile VisaOrderFile */
?>

<div class="panel panel-default">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Добавление файлов',
                'format' => 'raw',
                'value' => function (VisaOrder $model) use ($modelVisaOrderFile) {
                    $files = [];
                    foreach ($model->visaOrderFiles as $key => $visaOrderFiles) {
                        $downloadLink = '/order/file-download/?url=' . $visaOrderFiles::FILE_ORDER_PATH . $model->id . '/' . $visaOrderFiles->file;
                        $files[] =
                            $visaOrderFiles->title . ' / '
                            . Html::a('Скачать', $downloadLink) . ' '
                            . Html::a(
                                'Удалить',
                                ['visa/order/delete-visa-order-file', 'id' => $visaOrderFiles->id],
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
                    return $files . $this->render('_loadVisaOrderFile', ['modelVisaOrderFile' => $modelVisaOrderFile]);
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
                'value' => function (VisaOrder $model) {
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