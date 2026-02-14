<?php use common\models\Excursion;
use common\models\excursion\ExcursionGallery;

$gallery = ExcursionGallery::getExcursionGallery($excursion_id) ?>

<?php
    $counterImage = count($gallery);
?>
<?php if ($counterImage < 5) { ?>

<?php } else { ?>
    <div class="py-4">
      <div class="container-fluid">
        <div class="row g-4">
          <div class="col-xl-4">
            <div class="row g-4">
              <?php foreach ([0,1] as $index): ?>
                <div class="col-sm-6 col-xl-12">
                    <a href="<?= $gallery[$index]->getImgLink() ?>" class="link property-gallery">
                    <img src="<?= $gallery[$index]->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                    </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <a href="<?= $gallery[2]->getImgLink() ?>" class="link d-block property-gallery h-100">
              <img src="<?= $gallery[2]->getImgLink() ?>" alt="image" class="img-fluid w-100 h-100 object-fit-cover rounded-3">
            </a>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="row g-4">
                <?php foreach ([3,4] as $index): ?>
                    <?php if ($index == 3 || $index == 4): ?>
                        <div class="col-sm-6 col-xl-12">
                            <a href="<?= $gallery[$index]->getImgLink() ?>" class="link property-gallery">
                                <img src="<?= $gallery[$index]->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php foreach($gallery as $index => $item): ?>
                    <?php if ($index > 4): ?>
                        <div class="col-sm-6 col-xl-12 d-none">
                            <a href="<?= $gallery[$index]->getImgLink() ?>" class="link property-gallery">
                                <img src="<?= $gallery[$index]->getImgLink() ?>" alt="image" class="img-fluid w-100 rounded-3">
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php } ?>