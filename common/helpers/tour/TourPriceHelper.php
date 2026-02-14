<?php

namespace common\helpers\tour;

use common\helpers\CurrencyHelper;
use common\models\agent\AgentBonus;
use common\models\Tour;
use common\models\tour\TourFood;
use common\models\tour\TourVisa;
use common\models\TourCore;
use common\models\RoomTypePlacement;
use common\models\User;
use InvalidArgumentException;
use RuntimeException;
use Yii;

class TourPriceHelper
{
    /**
     * @var Tour Экземпляр модели даты тура
     */
    private $tour;

    /**
     * @var TourCore Экземпляр модели тура
     */
    private $tourCore;

    /**
     * @var int Количество взрослых
     */
    private $countAdults;

    /**
     * @var int Количество детей
     */
    private $countChildren;

    /**
     * @var int Количество младенцев
     */
    private $countBaby;

    /**
     * @var int Количество туристов
     */
    private $countPerson;

    /**
     * @var RoomTypePlacement Тип размещения
     */
    private $roomTypePlacement;

    /**
     * @var float|string расчет цены
     */
    private $calculatePrice;

    /**
     * @var float Цена за тур
     */
    private $price;

    /**
     * @var float Цена за тур со скидкой
     */
    private $salePrice;

    /**
     * @var float Цена агента
     */
    private $priceForAgent;

    /**
     * @var float Доход агента
     */
    private $agentProfitPrice;

    /**
     * @var TourVisa Виза
     */
    private $tourVisa;

    /**
     * @var TourFood Питание
     */
    private $tourFood;

    /**
     * @param Tour $tour Модель тура.
     * @param array $data Данные о туре и туристах.
     * ```
     *  int $data['countAdults'] Кол. взрослых.
     *  int $data['countChildren'] Кол. детей.
     *  int $data['countBaby'] Кол. младенцев.
     *  int $data['idRoomTypePlacement'] ID типа размещения.
     *```
     *
     * @throws InvalidArgumentException Если формат данных неверен.
     */
    public function __construct(Tour $tour, $data)
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Неверный формат данных');
        }

        $this->tour = $tour;
        $this->tourCore = $tour->tourCore;

        $this->countAdults = $data['countAdults'] ?? 0;
        $this->countChildren = $data['countChildren'] ?? 0;
        $this->countBaby = $data['countBaby'] ?? 0;
        $this->countPerson = $this->countAdults + $this->countChildren + $this->countBaby;

        $idRoomTypePlacement = $data['idRoomTypePlacement'];
        $this->roomTypePlacement = RoomTypePlacement::find()->where(['id' => $idRoomTypePlacement])->one();

        $this->tourVisa = $this->tour->getTourVisas()->andWhere(['visa_id' => $data['visaId']])->one();
        $this->tourFood = $this->tour->getTourFoods()->andWhere(['food_id' => $data['foodId']])->one();
    }

    /**
     * @return float|string
     */
    public function __toString()
    {
        return (string)$this->getPrice();
    }

    /**
     * Рассчитывает и устанавливает общую стоимость тура в $this->price
     *
     * @return self
     */
    public function calculatePrice(): self
    {
        try {
            $this->calculatePrice = 0;

            $this->calculatePrice += $this->getPackagePrice();
            $this->calculatePrice += $this->getTransferPrice();
            $this->calculatePrice += $this->getRoomTypePlacementPrice();
            $this->calculatePrice += $this->getFoodPrice();
            $this->calculatePrice += $this->getVisaPrice();

            $this->price = $this->calculatePrice;
        } catch (\InvalidArgumentException $e) {
            throw new RuntimeException('Неверные данные: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw new RuntimeException('Ошибка при расчете стоимости тура: ' . $e->getMessage());
        }

        return $this;
    }

    /**
     * Рассчитывает и устанавливает общую стоимость тура со скидкой в $this->salePrice
     *
     * @return self
     */
    public function calculateSalePrice(): self
    {
        try {
            $this->calculatePrice = 0;

            $this->calculatePrice += $this->getPackageSalePrice();
            $this->calculatePrice += $this->getTransferPrice();
            $this->calculatePrice += $this->getRoomTypePlacementPrice();
            $this->calculatePrice += $this->getFoodPrice();
            $this->calculatePrice += $this->getVisaPrice();

            $this->salePrice = $this->calculatePrice;
        } catch (\InvalidArgumentException $e) {
            throw new RuntimeException('Неверные данные: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw new RuntimeException('Ошибка при расчете стоимости тура со скидкой: ' . $e->getMessage());
        }

        return $this;
    }

    /**
     * Рассчитывает и устанавливает общую стоимость тура для агента в $this->priceForAgent
     *
     * @return self
     * @throws RuntimeException Если при расчете цены тура для агента возникла ошибка
     */
    public function calculatePriceForAgent($user = false): self
    {
        try {
            $userId = $user->id ?? false;
            $package = $this->tourCore->package;
            $modelAgentBonus = AgentBonus::getAgentBonus(AgentBonus::TYPE_TOUR, $userId);
            $agentTypePrice = $this->tourCore->package->agent_type_price;
            $agentTypePrice = $modelAgentBonus['agent_type_price'] ?? $agentTypePrice;

            if (!$this->salePrice) {
                $this->calculateSalePrice();
            }

            $agentPercentPrice = $modelAgentBonus['agent_percent_price'] ?? $package->agent_percent_price;
            $agentFixPrice = $modelAgentBonus['agent_fix_price'] ?? $package->agent_fix_price;

            $this->priceForAgent = $this->salePrice - ((($this->salePrice * $agentPercentPrice / 100)));

            if ($agentTypePrice === $package::TYPE_AGENT_PRICE_FIX) {
                $discountAgent = $agentFixPrice * $this->countPerson;
                $this->priceForAgent = $this->salePrice - $discountAgent;
            }

            $this->calculatePrice = $this->priceForAgent;

            return $this;
        } catch (\Exception $e) {
            throw new RuntimeException('Ошибка при расчете стоимости тура для агента: ' . $e->getMessage());
        }
    }

    /**
     * Рассчитывает и устанавливает доход агента в $this->agentProfitPrice
     *
     * @return self
     */
    public function calculateProfitForAgent(): self
    {
        if (!$this->salePrice || !$this->priceForAgent) {
            $this->calculateSalePrice();
        }

        $this->agentProfitPrice = $this->salePrice - $this->priceForAgent;

        return $this;
    }

    /**
     * Возвращает цену
     *
     * @return float|string
     */
    public function getPrice()
    {
        return $this->calculatePrice;
    }

    /**
     * Возвращает общую стоимость тура для агента
     *
     * @return float|string
     */
    public function getAgentProfitPrice()
    {
        return $this->calculatePrice;
    }

    /**
     * Возвращает комиссию агента
     *
     * @return float|string
     */
    public function getAgentCommision($userId)
    {
        $user = User::findOne($userId);

        if (($user && $user->isAgent()) || ($user && $user->isSubAgent())) {
            return $this->agentProfitPrice;
        } else {
            return '-';
        }
    }

    /**
     * Конвертирует цену тура в текущую валюту.
     *
     * @return self
     * @throws RuntimeException Если произошла ошибка при конвертации цены.
     */
    public function convert(): self
    {
        if (is_float($this->calculatePrice)) {
            try {
                $this->calculatePrice = CurrencyHelper::convertToCurrentCurrency($this->calculatePrice, false);
            } catch (\Exception $e) {
                throw new RuntimeException('Ошибка при конвертации цены: ' . $e->getMessage());
            }
        }

        return $this;
    }

    /**
     * Добавляет символ валюты к цене тура.
     *
     * @return self
     * @throws RuntimeException Если произошла ошибка при добавлении символа валюты.
     */
    public function addSymbolCurrency(): self
    {
        try {
            $this->calculatePrice = Yii::$app->formatter->asCurrency(
                $this->calculatePrice, CurrencyHelper::currentCurrencySymbol()
            );
        } catch (\Exception $e) {
            throw new RuntimeException('Ошибка при добавлении символа валюты: ' . $e->getMessage());
        }

        return $this;
    }

    /**
     * Проверяет, наличие скидки
     *
     * @return bool
     */
    public function hasSalePrice(): bool
    {
        if (!$this->price || !$this->salePrice) {
            $this->calculatePrice();
            $this->calculateSalePrice();
        }

        return $this->price > $this->salePrice;
    }

    /**
     * Рассчитывает и возвращает стоимость пакета тура
     *
     * @return float
     */
    private function getPackagePrice(): float
    {
        try {
            $package = $this->tourCore->package;
            $result = 0;

            if ($this->countAdults) {
                $result += ($package->price_adult + $this->tour->price_percent) * $this->countAdults;
            }

            if ($this->countChildren) {
                $result += ($package->price_child  + $this->tour->price_percent) * $this->countChildren;
            }

            if ($this->countBaby) {
                $result += $package->price_baby * $this->countBaby;
            }
        } catch (\RuntimeException $e) {
            throw new RuntimeException('Ошибка при расчете стоимости пакета: ' . $e->getMessage());
        }

        return $result;
    }

    /**
     * Рассчитывает и возвращает стоимость пакета тура со скидкой
     *
     * @return float
     */
    private function getPackageSalePrice(): float
    {
        $package = $this->tourCore->package;
        $result = 0;

        if ($this->countAdults) {
            $result += ($package->price_adult_sale + $this->tour->price_percent) * $this->countAdults;
        }

        if ($this->countChildren) {
            $result += ($package->price_child_sale + $this->tour->price_percent) * $this->countChildren;
        }

        if ($this->countBaby) {
            $result += ($package->price_baby_sale + $this->tour->price_percent) * $this->countBaby;
        }

        return $result;
    }

    /**
     * Возвращает стоимость трансфера
     *
     * @return float
     */
    private function getTransferPrice(): float
    {
        $result = $this->tourCore->transfer->price ?? 0;
        return $result * $this->countPerson;
    }

    /**
     * Возвращает стоимость размещения
     *
     * @return float
     */
    private function getRoomTypePlacementPrice(): float
    {
        $price = 0;

        if (!empty($this->tourCore->partner_id)) {
            $price = $this->roomTypePlacement->getParentRoomTypePlacementPrice($this->tourCore->partner_id);
        } elseif ($this->tourCore->tour_with_free_placement === TourCore::NOT_FREE_PLACEMENT) {
            $tourCoreTypeRoom = \common\models\TourCoreTypeRooms::findOne([
                'tour_id' => $this->tourCore->id,
                'room_id' => $this->roomTypePlacement->id
            ]);
            $price = $tourCoreTypeRoom ? $tourCoreTypeRoom->price : 0;
        }

        $countPerson = $this->countAdults + $this->countChildren;

        return $countPerson > 1
            ? $price
            : $price * $countPerson;
    }

    /**
     * Возвращает стоимость питания
     *
     * @return float
     */
    private function getFoodPrice(): float
    {
        $result = $this->tourFood->food_price ?? 0;
        return $result * ($this->countAdults + $this->countChildren);
    }

    /**
     * Возвращает стоимость визы
     *
     * @return float
     */
    private function getVisaPrice(): float
    {
        $result = $this->tourVisa->visa_price ?? 0;
        return $result * $this->countPerson;
    }

}
