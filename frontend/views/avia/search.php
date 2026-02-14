<?php

use common\models\avia\AviaLuggage;
use common\models\avia\AviaTicket;

/* @var $modelAviaTicketSearch common\models\avia\search\AviaTicketForUserSearch */
/* @var $aviaTicketDataProviderTo yii\data\ActiveDataProvider */
/* @var $aviaTicketDataProviderBack yii\data\ActiveDataProvider */
/* @var $aviaTicketDataProviderBig yii\data\ActiveDataProvider */

$this->registerCssFile('@web/css/tour/style.css');
$this->registerCssFile('@web/css/tour/plugins.css');
$this->registerCssFile('@web/css/template_first/form-tour.css');
$this->registerCssFile('@web/css/template_first/style-search-tours.css', ['depends' => 'frontend\assets\HeaderAsset']);
$this->registerCssFile('@web/css/avia/style.css');
$this->registerJsFile('@web/js/template_first/form-tour.js', ['depends' => 'frontend\assets\template_first\MainAsset']);
$this->registerJsFile('@web/js/avia/avia-form.js', ['depends' => 'frontend\assets\template_first\MainAsset']);
$this->registerJsFile('@web/js/avia/bootstrap.bundle.min.js', ['depends' => 'frontend\assets\template_first\MainAsset']);

$this->title = Yii::t('app', 'Результаты поиска - Авиабилеты онлайн');
$aviaOrderCountAdults = Yii::$app->request->get('SearchAviaForm')['number_of_adults'];
$aviaOrderCountChildren = Yii::$app->request->get('SearchAviaForm')['number_of_children'];
$aviaOrderCountBabies = Yii::$app->request->get('SearchAviaForm')['number_of_baby'];
?>

<div class="functionBox page-search-avia">
    <?= $this->render('_filter_form', ['aviaTicketSearch' => $modelAviaTicketSearch]); ?>

    <div class="search">
        <div class="search__union">
            <?= $this->render('_search-sidebar', ['aviaTicketSearch' => $modelAviaTicketSearch]); ?>
            <div class="container">
                <div class="search__block">
                    <div class="pre_loader_search_tour" style="display: none; justify-content: center; position: fixed; z-index: 4444; left: 50%; top: 50vh;">
                        <div style="display:flex;-webkit-flex:0 1 auto;flex:0 1 auto;-webkit-flex-direction:column;flex-direction:column;-webkit-flex-grow:1;flex-grow:1;-webkit-flex-shrink:0;flex-shrink:0;-webkit-flex-basis:25%;flex-basis:25%;max-width:25%;-webkit-align-items:center;align-items:center;-webkit-justify-content:center;justify-content:center;" data-reactid=".1.d"><div data-reactid=".1.d.0"><div style="width:60px;height:60px;position:relative;" data-reactid=".1.d.0.0"><div style="width:60px;height:60px;border:6px solid var(--red-color);opacity:0.4;border-radius:100%;perspective:800px;animation:anim_131668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.0"></div><div style="width:60px;height:60px;border:6px solid var(--red-color);opacity:0.4;border-radius:100%;perspective:800px;animation:anim_141668991286059 2s 0s infinite linear;animation-fill-mode:forwards;position:absolute;top:0;left:0;" data-reactid=".1.d.0.0.1"></div></div></div></div>
                    </div>

                    <div class="search__items" id="search-avia-list">
                        <?php /* @var $aviaTicket common\models\avia\AviaTicket */?>
                        <?php foreach ($aviaTicketDataProviderTo->getModels() as $aviaTicket) { ?>
                            <?php $aviaTicket->setCountTourists([
                                AviaTicket::ADULT => $aviaOrderCountAdults,
                                AviaTicket::CHILD => $aviaOrderCountChildren,
                                AviaTicket::BABY => $aviaOrderCountBabies,
                            ]); ?>

                            <?php if ($modelAviaTicketSearch->date_back) { ?>

                                <?php $aviaTicketsBack = $aviaTicketDataProviderBack->getModels() ?>
                                <?php foreach ($aviaTicketsBack as $aviaTicketBack) { ?>
                                    <?php $aviaTicketBack->setCountTourists([
                                        AviaTicket::ADULT => $aviaOrderCountAdults,
                                        AviaTicket::CHILD => $aviaOrderCountChildren,
                                        AviaTicket::BABY => $aviaOrderCountBabies,
                                    ]); ?>

                                    <?= $this->render('avia-search/_item', [
                                        'aviaTicket' => $aviaTicket,
                                        'aviaTicketBack' => $aviaTicketBack,
                                        'modelAviaTicketSearch' => $modelAviaTicketSearch,
                                        'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                                        'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                                        'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
                                        'aviaOrderCountAdults' => $aviaOrderCountAdults,
                                        'aviaOrderCountChildrens' => $aviaOrderCountChildren,
                                        'aviaOrderCountBabys' => $aviaOrderCountBabies,
                                    ]) ?>
                                <?php } ?>

                            <?php } else { ?>

                                <?= $this->render('avia-search/_item', [
                                    'aviaTicket' => $aviaTicket,
                                    'aviaTicketBack' => false,
                                    'modelAviaTicketSearch' => $modelAviaTicketSearch,
                                    'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                                    'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                                    'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
                                    'aviaOrderCountAdults' => $aviaOrderCountAdults,
                                    'aviaOrderCountChildrens' => $aviaOrderCountChildren,
                                    'aviaOrderCountBabys' => $aviaOrderCountBabies,
                                ]) ?>

                            <?php } ?>
                        <?php } ?>

                        <?php /* @var $aviaTicket common\models\avia\AviaTicket */?>
                        <?php foreach ($aviaTicketDataProviderBig->getModels() as $aviaTicket) { ?>
                            <?php $aviaTicket->setCountTourists([
                                AviaTicket::ADULT => $aviaOrderCountAdults,
                                AviaTicket::CHILD => $aviaOrderCountChildren,
                                AviaTicket::BABY => $aviaOrderCountBabies,
                            ]); ?>

                            <?php if ($modelAviaTicketSearch->date_back) { ?>
                                <?= $this->render('avia-search/_item', [
                                    'aviaTicket' => $aviaTicket,
                                    'aviaTicketBack' => $aviaTicket->bigTicket,
                                    'modelAviaTicketSearch' => $modelAviaTicketSearch,
                                    'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                                    'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                                    'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
                                    'aviaOrderCountAdults' => $aviaOrderCountAdults,
                                    'aviaOrderCountChildrens' => $aviaOrderCountChildren,
                                    'aviaOrderCountBabys' => $aviaOrderCountBabies,
                                ]) ?>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
