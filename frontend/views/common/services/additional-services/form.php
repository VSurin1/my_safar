<?php
    use frontend\assets\service\AdditionalServiceAssets;
    use common\models\service\AdditionalService;

    /* @var $modelAdditional AdditionalService[] */
    /* @var $tourCoreId int|null */

    AdditionalServiceAssets::register($this);
?>

<div class="additional-service">
    <div class="additional-service-title">
        <?= Yii::t('app', 'Дополнительные услуги') ?>
    </div>

    <?php $hasAdditionalService = false ?>
    <?php foreach ($modelAdditional as $item) {
        if (!empty($tourCoreId)) {
            $tourCoreAdditionalService = $item->getTourCoreAdditionalService($tourCoreId);
            if (
                empty($tourCoreAdditionalService)
                || (!empty($tourCoreAdditionalService) && $tourCoreAdditionalService->enabled !== 1)
            ) {
                continue;
            }
        }

        if ($item->type === $item::TYPE_TRANSFER) {
            echo $this->render('form-type-transport', ['model' => $item]);
        } elseif ($item->type === $item::TYPE_TRAIN) {
            echo $this->render('form-type-train', ['model' => $item]);
        } elseif ($item->type === $item::TYPE_STANDARD) {
            echo $this->render('form-type-standard', ['model' => $item]);
        }

        $hasAdditionalService = true;
    } ?>
</div>