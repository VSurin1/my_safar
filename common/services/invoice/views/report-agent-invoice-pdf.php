<?php

use common\models\voucher\VoucherLogo;

/* @var array $data */

$modelVoucherLogo = VoucherLogo::findOne(1);
?>

<body>
    <div class="report-agent-body">
        <img src="<?= $modelVoucherLogo->getVoucherLogo() ?>" alt="invoice-logo" style="height: 70px; object-fit: cover; margin-bottom: 20pt;">

        <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 10pt;" class="invoice-main-title">
            <tr>
                <td style="width: 45%; background-color: #e60012; height: 30px; border: 1px solid #e60012; border-radius: 25pt;"></td>
                <td style="width: 40%; font-size: 36pt; font-weight: bold; text-align: center;">ОТЧЕТ АГЕНТА</td>
                <td style="width: 15%; background-color: #e60012; height: 30px; border: 1px solid #e60012; border-radius: 25pt;"></td>
            </tr>
        </table>
        <div style="text-align: right; font-size: 14pt; margin-top: -10pt;">
            Дата выставления <br>
            <?= date('d.m.Y') ?>
        </div>
    </div>
    <br>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <div class="bold">Агент/Получатель:</div><br>
                <div>
                    <span class="bold">ОсОО Safar Travel (Сафар Трэвэл)</span><br>
                    <span class="bold">ЗАО</span> Название Банка<br>
                    <span class="bold">ИНН:</span> 00000000000001<br>
                    <span class="bold">БИК:</span> 000002<br>
                    <span class="bold">Банк получателя:</span> Название Банка Получателя<br>
                    <span class="bold">Счет получателя:</span> Счет Получателя
                </div>
            </td>
            <td style="width: 50%; vertical-align: top; text-align: right;">
                <div class="bold">Принципал/Пользователь:</div><br>
                <div>
                    <span class="bold"><?= $data['userFullName'] ?></span><br>
                    <span class="bold">ИНН:</span> <?= $data['inn'] ?><br>

                    <?php if (!empty( $data['checkingAccount'])) { ?>
                        Р./с<?= $data['checkingAccount'] ?><br>
                    <?php } ?>

                    <?php if (!empty( $data['bik'])) { ?>
                        <span class="bold">БИК:</span> <?= $data['bik'] ?><br>
                    <?php } ?>

                    <?php if (!empty( $data['bank'])) { ?>
                        <span class="bold">Банк:</span> <?= $data['bank'] ?>
                    <?php } ?>
                </div>
            </td>
        </tr>
    </table>

    <div class="pdf-table-wrapper" style="margin-bottom: 40pt;">
        <table class="report-agent-table">
            <thead>
            <tr>
                <th style="border-left: none;">№</th>
                <th>Наименование</th>
                <th>К-во туристов</th>
                <th style="border-right: none;">Сумма</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="border-left: none; text-align: center;">1</td>
                <td>
                    <?= $data['title_1'] ?>
                </td>
                <td><?= $data['tourist_count'] ?></td>
                <td style="border-right: none;"><?= $data['sum_1'] ?> KGS</td>
            </tr>
            <tr>
                <td style="border-left: none;"></td>
                <td>
                    Виза, страховка
                </td>
                <td><?= $data['tourist_count'] ?></td>
                <td style="border-right: none;"><?= $data['sum_2'] ?> KGS</td>
            </tr>
            <tr>
                <td style="border-left: none;"></td>
                <td>
                    <?= $data['title_2'] ?>
                </td>
                <td><?= $data['tourist_count'] ?></td>
                <td style="border-right: none;"><?= $data['sum_3'] ?> KGS</td>
            </tr>
            <tr class="last-td">
                <td style="border-left: none;"></td>
                <td class="bold">
                    Итого сумма возмещаемых затрат:
                </td>
                <td></td>
                <td style="border-right: none;"><?= $data['sum_4'] ?> KGS</td>
            </tr>
            <tr class="last-td">
                <td style="border-left: none;"></td>
                <td class="bold">
                    Агентское вознаграждение
                </td>
                <td></td>
                <td style="border-right: none;"><?= $data['sum_5'] ?> KGS</td>
            </tr>
            <tr class="last-td">
                <td style="border-left: none; border-bottom: none;"></td>
                <td style="border-bottom: none;">
                    Общая стоимость:
                </td>
                <td style="border-bottom: none; border-left: none;"></td>
                <td style="border-bottom: none; border-right: none;"><?= $data['sum_6'] ?> KGS</td>
            </tr>
            </tbody>
        </table>
    </div>

    <p class="bold">
        Сумма прописью (KGS): <span style="text-decoration: underline;">
            <?= $data['totalPriceText'] ?>
        </span>
    </p>

    <table class="signature-table">
        <tr>
            <td class="director-info bold">
                Фамилия Имя Отчество Директора,<br>
                Директор “Safar Travel”
            </td>
            <td class="signature-cell">
                <img src="<?= Yii::$app->params['frontSite'] ?>/img/invoice/caption.png" alt="Подпись" class="signature-img">
                <hr class="signature-line">
                <div class="signature-label">Подпись</div>
            </td>
            <td class="stamp-cell">
                <img src="<?= Yii::$app->params['frontSite'] ?>/img/invoice/stamp.png" alt="Печать" class="stamp-img">
            </td>
        </tr>
    </table>

    <p class="italic-bold">
        Пользователь в течении 5(пяти) календарных дней с момента получения настоящего отчета, имеет право предъявить письменные мотивированные претензии Safar Travel, при их наличии.
    </p>

    <p class="italic-bold">
        В случае не предъявления Пользователем письменных претензий в указанный срок,
        обязательств Safar Travel считаются выполненным надлежащим образом, в полном объеме и принятыми Пользователем.
    </p>
</body>