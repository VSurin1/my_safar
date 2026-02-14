<?php if ($airports) { ?>
    <?php foreach ($airports as $key => $item) { ?>
        <li class="items-dropdown__item _item" id="airport_<?= $item['id'] ?>">
            <label class="items-dropdown__label">
                <input data-search-input class="inp-hidden" type="radio"
                       name="city-of-arrival" value="<?= $item['title'] ?>">
                <span data-serch-line class="items-dropdown__content transfer_airport_input"
                      data-id="<?= $item['id'] ?>">
                    <span class="items-dropdown__title"><?= $item['title'] ?></span>
                </span>
            </label>
        </li>
    <?php } ?>
<?php } ?>
