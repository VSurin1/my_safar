<?php

?>

<tr>
    <td>
        <?= $model['id'] ?>
    </td>
    <td>
        <?php
            $date = Yii::$app->formatter->asDate($model['created_date'], 'php:d.m.Y');
            $time = Yii::$app->formatter->asTime($model['created_date'], 'php:H:i');
            echo $date . " ($time)";
        ?>
    </td>
    <td>
        <?= $model['type'] ?>
    </td>
    <td>
        <?= $model['fio'] ?>

        <?php if ($model['is_sub_agent_order']): ?>
            <hr style="border-width: 2px; border-color: #e0e0e0;">
            <p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'><?= Yii::t('app', 'Сотрудник') ?></p>
        <?php endif; ?>
    </td>
    <td>
        <?= $model['email'] ?>
    </td>
    <td>
        <?= $model['phone'] ?>
    </td>
    <td>
        <?= $model['date'] ?>
    </td>
    <td>
        <?php
            $statusText = $model['status']['label'];
            $statusHtml = '';

            switch ($model['status']['key']) {
                case 0:
                    $statusHtml = "<p style='color: #fff;background: #ff0000;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                case 1:
                    $statusHtml = "<p style='color: #fff;background: #ff7500;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                case 2:
                    $statusHtml = "<p style='color: #fff;background: #0000e8;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                case 3:
                    $statusHtml = "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                case 4:
                    $statusHtml = "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                case 5:
                    $statusHtml = "<p style='color: #fff;background: #00a65a;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                case 6:
                    $statusHtml = "<p style='color: #fff;background: #c89d0c;border-radius: 25px;padding: 3px 7px;white-space: nowrap; width: max-content; font-size: 14px;'>$statusText</p>";
                    break;
                default:
                    $statusHtml = "<p>$statusText</p>";
                    break;
            }

            echo $statusHtml;
        ?>
    </td>
    <td>
        <?= $model['price_old'] ?>
    </td>
    <td>
        <?= $model['price'] ?>
    </td>
    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAgent()) { ?>
        <td>
            <?= $model['agent_commission'] ?>
        </td>
    <?php } ?>
    <td>
        <?= $model['tourist_count'] ?>
    </td>
    <td>
        <?php
            $names = [];

            if (is_array($model['tourists'])) {
                foreach ($model['tourists'] as $tourist) {
                    $fullName = $tourist['last_name'] . ' ' . $tourist['first_name'];
                    $names[] = $fullName;
                }
            } else {
                $names[] = $model['tourists'];
            }

            echo implode(', ', $names);
        ?>
    </td>
    <td>
        <?= $model['tour_city'] ?>
    </td>
    <td>
        <?= $model['type_placement'] ?>
    </td>
    <td>
        <?= $model['type_food'] ?>
    </td>
    <td>
        <?= $model['guide'] ?>
    </td>
    <td>
        <?= $model['hotel'] ?>
    </td>
    <td>
        <?= $model['avia_company'] ?>
    </td>
    <td>
        <?= $model['type_visa'] ?>
    </td>
    <td>
        <?= $model['additional_services'] ?>
    </td>
    <td>
        <?= $model['request_note'] ?>
    </td>
    <td>
        <?= $model['voucher'] ?>
    </td>
</tr>
