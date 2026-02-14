<?php if ($cities) { ?>
    <?php foreach ($cities as $key => $item) { ?>
        <li class="items-dropdown__item transfer_from_city_item" id="transfer_from_city_<?= $item['city_id'] ?>">
            <label class="items-dropdown__label">
                <input data-search-input="" class="inp-hidden" type="radio" name="transfer_from_city" value="<?= $item['title'] ?>">
                <span data-serch-line="" class="items-dropdown__content transfer_from_city_input" data-id="<?= $item['city_id'] ?>">
                                                    <span class="items-dropdown__title"><?= $item['title'] ?></span>
                                            </span>
            </label>
        </li>
    <?php } ?>
<?php } ?>


