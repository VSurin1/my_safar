<div data-v-683b5632="" id="months">
    <div data-v-5f12943e="" data-v-605ab672="" data-v-683b5632=""
         class="schedule-calendar-datepicker schedule-calendar adjust">
        <div data-v-1af036b1="" data-v-5f12943e=""
             class="custom-date-picker breakpoint-default scroll-size-2">
            <div data-v-1af036b1="" class="months">
                <?php foreach ($mounths as $title => $mounth): ?>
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
                                                class="cell available excursion_date"
                                                data-full_date="<?= $day['full_date'] ?>"
                                            >
                                                <div data-v-5f12943e=""
                                                     data-v-86c0215e=""
                                                     data-test="booking-form-calendar-day-available"
                                                     class="cell-day"
                                                >
                                                    <?= $day['date'] ?>
                                                    <div data-v-5f12943e="" data-v-86c0215e="" class="price">
                                                         <?= $day['price'] ?>
                                                    </div>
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
            <div data-v-1af036b1="" class="prev">
                <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                    <svg data-v-3f2998e8="" width="100%" height="100%" role="img"
                         id="Layer_1"
                         style="enable-background:new 0 0 512 512;" version="1.1"
                         viewBox="0 0 512 512"
                         xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink">
																<polygon
                                                                        points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
															</svg>

                    <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
                    </svg>
                </i>
            </div>
            <div data-v-1af036b1="" class="close">
                <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                    <svg viewBox="0 0 48 48"
                         xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M38 12.83l-2.83-2.83-11.17 11.17-11.17-11.17-2.83 2.83 11.17 11.17-11.17 11.17 2.83 2.83 11.17-11.17 11.17 11.17 2.83-2.83-11.17-11.17z"/>
                        <path d="M0 0h48v48h-48z" fill="none"/>
                    </svg>
                    <use data-v-3f2998e8="" xlink:href="#calendararrow"></use>
                    </svg>
                </i>
            </div>
            <div data-v-1af036b1="" class="next">
                <i data-v-3f2998e8="" data-v-1af036b1="" class="icon">
                    <svg data-v-3f2998e8=""
                         width="100%" height="100%" role="img"
                         id="Layer_1" style="enable-background:new 0 0 512 512;"
                         version="1.1"
                         viewBox="0 0 512 512" xml:space="preserve"
                         xmlns="http://www.w3.org/2000/svg"
                         xmlns:xlink="http://www.w3.org/1999/xlink">
																<polygon
                                                                        points="160,115.4 180.7,96 352,256 180.7,416 160,396.7 310.5,256 "/>
															</svg>
                </i>
            </div>
        </div>
    </div>
</div>

