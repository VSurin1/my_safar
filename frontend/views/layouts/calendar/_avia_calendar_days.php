<div data-v-1af036b1="" class="months">
    <?php use common\helpers\CurrencyHelper;

    foreach ($mounths as $title => $mounth): ?>
        <div
                data-v-86c0215e=""
                data-v-1af036b1=""
                class="calendar-month"
        >
            <div data-v-86c0215e="" class="title"><?= $mounth['month'] . ' ' . $mounth['year'] ?></div>
            <table data-v-86c0215e="" class="month">
                <thead data-v-86c0215e="">
                <tr data-v-86c0215e="">
                    <th data-v-86c0215e="">пн</th>
                    <th data-v-86c0215e="">вт</th>
                    <th data-v-86c0215e="">ср</th>
                    <th data-v-86c0215e="">чт</th>
                    <th data-v-86c0215e="">пт</th>
                    <th data-v-86c0215e="">сб</th>
                    <th data-v-86c0215e="">вс</th>
                </tr>
                </thead>
                <tbody data-v-86c0215e="" class="<?= $title . '_month_tbody' ?>">
                <?php foreach ($mounth['weeks'] as $weeks): ?>
                    <tr data-v-86c0215e="">
                        <?php foreach ($weeks as $day): ?>
                            <?php if ($day['status'] == 0): ?>
                                <td data-v-5f12943e="" data-v-86c0215e=""
                                    class="cell disabled"
                                    data-full_date="<?= $day['full_date'] ?>">
                                    <div data-v-5f12943e=""
                                         data-v-86c0215e=""
                                         class="cell-day">
                                        <?= $day['date'] ?>
                                        <div
                                                data-v-5f12943e=""
                                                data-v-86c0215e=""
                                                class="price"
                                                style="display: none">
                                            u ndefined
                                        </div>
                                    </div>
                                </td>
                            <?php elseif ($day['status'] == 1): ?>
                                <td data-v-5f12943e=""
                                    data-v-86c0215e=""
                                    class="cell available avia-start_date "
                                    data-full_date="<?= $day['full_date'] ?>"
                                    data-days="<?= $day['number_of_nights'] ?>"
                                >
                                    <div data-v-5f12943e=""
                                         data-v-86c0215e=""
                                         data-test="booking-form-calendar-day-available"
                                         class="cell-day"
                                    >
                                        <?= $day['date'] ?>
<!--                                        <div data-v-5f12943e="" data-v-86c0215e="" class="price">-->
<!--                                            --><?php //= str_replace(',00', '', $day['price']) ?>
<!--                                        </div>-->
                                    </div>
                                </td>
                            <?php elseif ($day['status'] == 3): ?>
                                <td
                                        data-v-5f12943e=""
                                        data-v-86c0215e=""
                                        data-full_date="<?= $day['full_date'] ?>"
                                        class="cell disabled"
                                        style="display: none"
                                >
                                    <div
                                            data-v-5f12943e=""
                                            data-v-86c0215e=""
                                            class="cell-day"
                                    >
                                        27
                                        <div
                                                data-v-5f12943e=""
                                                data-v-86c0215e=""
                                                class="price"
                                                style="display: none"
                                        >
                                            u ndefined
                                        </div>
                                    </div>
                                </td>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
</div>