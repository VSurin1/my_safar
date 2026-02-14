<?php

?>

<?php foreach ($modelCityToTitles as $key => $cityTo): ?>
    <li class="tour-list__cities-to-item">
        <a href="#" data-city-to-id="<?= $key; ?>" class="tour-list__cities-to-item-link"><?= $cityTo; ?></a>
    </li>
<?php endforeach; ?>