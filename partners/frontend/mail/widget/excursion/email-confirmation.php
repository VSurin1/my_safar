<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css?family=Work+Sans:400,700" rel="stylesheet">
    <style type="text/css">
        body {
            text-align: center;
            margin: 0 auto;
            width: 650px;
            font-family: "Work Sans", sans-serif;
            background-color: #f6f7fb;
            display: block;
        }

        ul {
            margin: 0;
            padding: 0;
        }

        li {
            display: inline-block;
            text-decoration: unset;
        }

        a {
            text-decoration: none;
        }

        p {
            margin: 15px 0;
        }

        h5 {
            color: #444;
            text-align: left;
            font-weight: 400;
        }

        .text-center {
            text-align: center
        }

        .main-bg-light {
            background-color: #fafafa;
        }

        .title {
            color: #444444;
            font-size: 22px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 10px;
            padding-bottom: 0;
            text-transform: uppercase;
            display: inline-block;
            line-height: 1;
        }

        table {
            margin-top: 30px
        }

        table.top-0 {
            margin-top: 0;
        }

        table.order-detail,
        .order-detail th,
        .order-detail td {
            border: 1px solid #ddd;
            border-collapse: collapse;
        }

        .order-detail th {
            font-size: 16px;
            padding: 15px;
            text-align: center;
        }

        .temp-social td {
            text-align: center;
        }

        .temp-social td {
            display: inline-block;
            margin-right: 15px;
        }

        .deliver-status li h6 {
            margin-top: 0;
            margin-bottom: 0;
        }

        .deliver-status__image {
            height: 80px;
            width: 100%;
            margin: 0 auto;
        }

        .deliver-status__image img {
            max-width: 100%;
            height: 100%;
            object-fit: contain;
        }
    </style>
</head>

<body style="margin: 20px auto;">
<table align="center" border="0" cellpadding="0" cellspacing="0"
       style="padding:30px;background-color: #fff; -webkit-box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);width: 650px; padding-top: 0;">
    <tbody>
    <tr>
        <td>
            <table align="center" style="text-align: center; width: 100%;" border="0" cellpadding="0" cellspacing="0">
                <tbody>
                <tr>
                    <td style="width: 244px; text-align: center;">
                        <img style="width:244px; height:144px;  object-fit: contain;" src="<?= $linkImageDir ?>/logo.png" alt="logo">
                    </td>
                </tr>
                <tr>
                    <td>
                        <p style="color:#444444;">Добрый день Test, рады Вас видеть, спасибо, что выбрали Safar Travel.</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div style="border-top:1px solid #d9d9d9;height:1px;margin-top: 20px;"></div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p style="color:#444444;">Ваш заказ почти оформлен. Пожалуйста <b>подтвердите Вашу почту</b></p>
                    </td>
                </tr>
                <tr>
                    <td><a href="<?= $linkConfirm ?>"
                           style="color: #104050;font-size: 17px;font-weight:600; margin:0;text-decoration: underline;">Подтвердить
                            почту</a></td>
                </tr>
                </tbody>
            </table>
            <table align="center" style="text-align: center; width: 100%;" border="0" cellpadding="0" cellspacing="0">
                <tbody>
                <tr>
                    <td>
                        <div style="border-top:1px solid #d9d9d9;height:1px;margin-top: 20px;"></div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <h2 style="color: #444444; margin-top: 65px;">Детали заказа:</h2>
                        <div class="deliver-status__image">
                            <img src="<?= $linkImageDir ?>/confirmation.png" alt="confirmation">
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
            <table class="order-detail" border="0" cellpadding="0" cellspacing="0" align="left">
                <tbody>
                <tr align="left">
                    <th>УСЛУГА</th>
                    <th style="padding-left: 15px;">ДЕТАЛИ</th>
                    <th>ЦЕНА</th>
                </tr>
                <tr>
                    <td style="position: relative; width: 200px;padding: 20px 0px;">
                        <h5 style="margin-top: 15px;padding-left: 15px;padding-right: 15px;">Экскурсия в Дубай</h5>
                    </td>
                    <td valign="top" style="padding: 20px 0px; padding-left: 15px;padding-right: 15px;width: 250px;">
                        <h5 style="margin-top: 15px;">Дата экскурсии: 15.05.23</h5>
                    </td>
                    <td valign="top" style="padding: 20px 0px;padding-left: 15px;padding-right: 15px;width: 80px;">
                        <h5 style="font-size: 14px; color:#444;margin-top:15px"><b>$100</b></h5>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"
                        style="line-height: 49px;font-size: 13px;color: #000000;padding-left: 20px;text-align:left;border-right: unset;">
                        Стоимость:</td>
                    <td class="price" colspan="3"
                        style="line-height: 49px;text-align: right;padding-right: 28px;font-size: 13px;color: #000000;text-align:right;border-left: unset;">
                        <b>$100</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"
                        style="line-height: 49px;font-size: 13px;color: #000000;padding-left: 20px;text-align:left;border-right: unset;">
                        Скидка:</td>
                    <td class="price" colspan="3"
                        style="line-height: 49px;text-align: right;padding-right: 28px;font-size: 13px;color: #000000;text-align:right;border-left: unset;">
                        <b>$10</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"
                        style="line-height: 49px;font-family: Arial;font-size: 13px;color: #000000;padding-left: 20px;text-align:left;border-right: unset;">
                        К оплате: </td>
                    <td class="price" colspan="3"
                        style="line-height: 49px;text-align: right;padding-right: 28px;font-size: 13px;color: #000000;text-align:right;border-left: unset;">
                        <b>$90</b>
                    </td>
                </tr>
                </tbody>
            </table>
            <table class="main-bg-light text-center top-0" align="center" border="0" cellpadding="0" cellspacing="0"
                   width="100%">
                <tbody>
                <tr>
                    <td style="padding: 30px;">
                        <div>
                            <div style="margin: 20px auto 0;"></div>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 20px auto 0;">
                                <tbody>
                                <tr>
                                    <td>
                                        <p style="font-size:14px; margin:8px 0; color:#aba8a8;">Safar Travel - 2026 - Все права
                                            защищены</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>
</body>

</html>