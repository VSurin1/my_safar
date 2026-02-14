<?php

use common\helpers\TextHelper;

$ageGroups = [
    'number_of_adults' => ['взрослый', 'взрослых', 'взрослых'],
    'number_of_children' => ['ребёнок', 'детей', 'детей'],
    'number_of_baby' => ['младенец', 'младенца', 'младенцев']
];

$persons = [];

foreach ($ageGroups as $group => $words) {
    $count = Yii::$app->request->get('TourForm')[$group] ?? 0;
    if ($count > 0) {
        $persons[] = TextHelper::formatWordByCount($count, ...$words);
    }
}

?>

<?php if (!empty($persons)) { ?>
    <div class="search-tour--style-text-persons <?= $classAgent ?>">
        <?= implode(', ', $persons) ?>
    </div>
<?php } ?>
