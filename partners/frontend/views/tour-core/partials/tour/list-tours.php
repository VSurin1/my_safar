<?php

use yii\helpers\Url;

/* @var $tourCoreModel common\models\TourCore */
?>

<div class="invoice overflow-auto" style="min-height: auto; margin-bottom: 50px;">
    <div style="min-width: 600px">
        <main style="padding-bottom: 0;">
            <table>
                <tbody>
                    <?php foreach ($tourCoreModel->toursNotDeleted as $tour) { ?>
                        <tr>
                            <td class="no">
                                <?= Yii::$app->formatter->asDate($tour->start_date, 'dd.MM.yyyy') ?>
                            </td>
                            <td class="text-left" colspan="2">
                                <h3 class="name-price"><?= $tourCoreModel->title ?></h3>
                                <span class="description-price">Страна отправления - Страна прибытия</span>
                            </td>
                            <td style="text-align: center;display: flex;flex-direction: column;align-items: center;justify-content: center;">
                                <a href="<?= Url::to(['/tour-core/update', 'tourCoreId' => $tourCoreModel->id, 'tourId' => $tour->id]) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         width="24" height="24" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round"
                                         class="feather feather-edit text-white"
                                    >
                                        <path
                                                d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                        </path>
                                        <path
                                                d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                        </path>
                                    </svg>
                                    <span style=" font-size: 10px; display: block; margin-top: 3px; ">
                                        редактировать
                                    </span>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="notices">
                <div>Подсказка:</div>
                <div class="notice">
                    Вы можете создать новую дату или отредактировать старую дату
                </div>
            </div>
        </main>
    </div>
    <div>
        <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
    </div>
</div>