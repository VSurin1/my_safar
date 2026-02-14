<?php

use common\models\modules\ModuleSettings;
use yii\data\ActiveDataProvider;
use frontend\models\form\TourForm;
use yii\widgets\LinkPager;
use common\models\RoomTypePlacement;

/* @var $dataProvider ActiveDataProvider */
/* @var $modelTourForm TourForm */
/* @var $tourBaskets Array */
/* @var $roomTypePlacement Array */
/* @var $moduleStateInstallment string */
/* @var $valuesWithKeysForModule ModuleSettings */
?>

<?php foreach ($dataProvider->getModels() as $modelTour): ?>
    <?php
        $selectedRoomTypePlacementIds = method_exists($modelTourForm, 'getSelectedTypesRoomIds')
            ? $modelTourForm->getSelectedTypesRoomIds()
            : [(int)($modelTourForm->types_room ?? 0)];

        $selectedVisaIdRaw = $modelTourForm->visa ?? (Yii::$app->request->get('TourForm')['visa'] ?? 0);
        $selectedVisaId = (int)(is_array($selectedVisaIdRaw) ? ($selectedVisaIdRaw[0] ?? 0) : $selectedVisaIdRaw);

        $selectedFoodIdRaw = $modelTourForm->food ?? (Yii::$app->request->get('TourForm')['food'] ?? 0);
        $selectedFoodId = (int)(is_array($selectedFoodIdRaw) ? ($selectedFoodIdRaw[0] ?? 0) : $selectedFoodIdRaw);

        $availableRoomTypePlacementIds = array_values(array_unique(array_map(
            static function ($typeRoom) {
                return (int)$typeRoom->room_id;
            },
            $modelTour->tourCore->tourCoreTypeRooms ?? []
        )));
        $availableRoomTypePlacementIds = RoomTypePlacement::normalizeIds($availableRoomTypePlacementIds);

        if ($selectedRoomTypePlacementIds) {
            $selectedRoomTypePlacementIds = RoomTypePlacement::normalizeIds($selectedRoomTypePlacementIds);
            $roomTypePlacementIdsToRender = $availableRoomTypePlacementIds
                ? array_values(array_intersect($selectedRoomTypePlacementIds, $availableRoomTypePlacementIds))
                : $selectedRoomTypePlacementIds;

            if (!$roomTypePlacementIdsToRender) {
                continue;
            }
        } else {
            $roomTypePlacementIdsToRender = $availableRoomTypePlacementIds;

            if (!$roomTypePlacementIdsToRender) {
                $roomTypePlacementIdsToRender = array_map('intval', array_keys($roomTypePlacement ?? []));
                $roomTypePlacementIdsToRender = RoomTypePlacement::normalizeIds($roomTypePlacementIdsToRender);
            }
        }

        if ($selectedVisaId > 0) {
            $visaIdsToRender = [$selectedVisaId];
        } else {
            $visaIdsToRender = array_values(array_unique(array_map(
                static function ($tourVisa) {
                    return (int)$tourVisa->visa_id;
                },
                $modelTour->tourVisas ?? []
            )));
            $visaIdsToRender = array_values(array_filter($visaIdsToRender, static function ($id) {
                return (int)$id > 0;
            }));

            if (!$visaIdsToRender) {
                $visaIdsToRender = [1];
            }
        }

        if ($selectedFoodId > 0) {
            $foodIdsToRender = [$selectedFoodId];
        } else {
            $foodIdsToRender = array_values(array_unique(array_map(
                static function ($tourFood) {
                    return (int)$tourFood->food_id;
                },
                $modelTour->tourFoods ?? []
            )));
            $foodIdsToRender = array_values(array_filter($foodIdsToRender, static function ($id) {
                return (int)$id > 0;
            }));

            if (!$foodIdsToRender) {
                $foodIdsToRender = [1];
            }
        }
    ?>

    <?php foreach ($roomTypePlacementIdsToRender as $roomTypePlacementId): ?>
        <?php foreach ($visaIdsToRender as $visaId): ?>
            <?php foreach ($foodIdsToRender as $foodId): ?>
                <?= $this->render('tour-item', [
                    'modelTour' => $modelTour,
                    'modelTourForm' => $modelTourForm,
                    'tourBaskets' => $tourBaskets[$modelTour->id],
                    'roomTypePlacement' => $roomTypePlacement,
                    'roomTypePlacementId' => $roomTypePlacementId,
                    'visaId' => $visaId,
                    'foodId' => $foodId,
                    'moduleStateInstallment' => $moduleStateInstallment,
                    'valuesWithKeysForModule' => $valuesWithKeysForModule,
                ]) ?>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endforeach; ?>

<div class="tour-search-pagination">
    <?= LinkPager::widget([
        'pagination' => $dataProvider->pagination,
    ]); ?>
</div>
