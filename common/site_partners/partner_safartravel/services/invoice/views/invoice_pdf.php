<?php
use common\models\voucher\VoucherLogo;

/* @var array $data */

$modelVoucherLogo = VoucherLogo::findOne(1);
?>

<body>
    <div class="invoice-body">

        <img src="<?= $modelVoucherLogo->getVoucherLogo() ?>" alt="invoice-logo" style="height: 70px; object-fit: cover; margin-bottom: 20pt;">

        <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 10pt;" class="invoice-main-title">
            <tr>
                <td style="width: 40%; background-color: #02975e; height: 30px; border: 1px solid #02975e; border-radius: 25pt;"></td>
                <td style="width: 45%; font-size: 36pt; font-weight: bold; text-align: center;">СЧЕТ НА ОПЛАТУ SAFAR</td>
                <td style="width: 15%; background-color: #02975e; height: 30px; border: 1px solid #02975e; border-radius: 25pt;"></td>
            </tr>
        </table>
        <div style="text-align: right; font-size: 14pt; margin-top: -10pt;">
            Дата выставления <br>
            <?= $data['invoiceCreationDate'] ?>
        </div>
    </div>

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
                <br>
                <div>
                    <span class="bold">ОсОО Safar Travel (Сафар Трэвэл)</span><br>
                    <span class="bold">ОАО</span> Название Банка<br>
                    <span class="bold">ИНН:</span> 00000000000003<br>
                    <span class="bold">БИК:</span> 000004<br>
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

    <div class="pdf-table-wrapper">
        <table class="table">
            <thead>
            <tr>
                <th style="border-left: none;">№</th>
                <th>Наименование</th>
                <th>Ед.</th>
                <th>Количество</th>
                <th>Цена</th>
                <th style="border-right: none;">Сумма</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td style="border-left: none;">1</td>
                <td>
                    <?= $data['services']['title'] ?>, заявка <?= $data['number'] ?>,<br>
                    туристы <?= $data['numbersTourist'] ?>* дата вылета - <?= $data['date'] ?>
                </td>
                <td>шт.</td>
                <td>1</td>
                <td class="right"><?= $data['services']['amount'] ?></td>
                <td style="border-right: none;" class="right"><?= $data['services']['amount'] ?></td>
            </tr>
            <tr>
                <td colspan="6" style="padding: 0; border: none;">
                    <table class="amount-table">
                        <tr>
                            <td class="right bold first-td right-border" style="width: 75%;">Итого:</td>
                            <td class="right bold first-td"><?= $data['services']['amount'] ?></td>
                        </tr>
                        <tr>
                            <td class="right bold right-border">Налог(НДС):</td>
                            <td class="right">не облагается НДС</td>
                        </tr>
                        <tr>
                            <td class="right bold right-border border-bottom-none">Всего к оплате:</td>
                            <td class="right bold border-bottom-none"><?= $data['services']['amount'] ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
            </tbody>
        </table>
    </div>

    <p class="footer-note">
        *<?= $data['tourists'] ?>
    </p>

    <p class="total-words">
        Всего наименований: 1. на сумму <span class="bold"><?= $data['services']['amount'] ?></span><br>
        <span class="bold"><?= $data['convertAmount'] ?></span>
    </p>

    <table class="signature-table">
        <tr>
            <td class="director-info bold">
                Имя Фамилия Отчество Директора,<br>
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
        При оплате просьба указать номер заявки и дату вылета.
    </p>

    <p class="italic-bold">
        Оплата настоящего счета признается полным и безоговорочным акцептом Плательщика условий Публичной оферты и заказа, размещенных на интернет-сайте
        <a href="https://ourtest.wts.online/" target="_blank">https://ourtest.wts.online</a>
        и мобильном приложении “Safar Travel”.
    </p>

    <p class="italic-bold">
        Настоящий счет на оплату является действительным до 23:59 часов следующего календарного дня, в котором он был выставлен.
    </p>
</body>