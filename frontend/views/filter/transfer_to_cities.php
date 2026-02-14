<?php if ($cities) { ?>
    <?php foreach ($cities as $key => $item) { ?>
        <li class="items-dropdown__item transfer_city_item" id="transfer_city_<?= $item['city_id'] ?>">
            <label class="items-dropdown__label">
                <input data-search-input class="inp-hidden" type="radio"
                       name="city transfer value-2" value="<?= $item['title'] ?>">
                <span data-serch-line class="items-dropdown__content transfer_to_city_input"
                      data-id="<?= $item['city_id'] ?>">
        <span class="items-dropdown__title"><?= $item['title'] ?></span>
    </span>
            </label>
        </li>
    <?php } ?>
<?php } ?>


