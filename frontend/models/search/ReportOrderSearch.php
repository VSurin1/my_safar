<?php

namespace frontend\models\search;

use common\models\avia\AviaTicketOrder;
use common\models\Order;
use common\models\hotel\HotelOrder;
use common\models\service\AdditionalService;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use common\models\User;
use common\models\Tour;
use common\helpers\tour\TourPriceHelper;
use yii\helpers\Html;
use Yii;
use yii\base\Model;
use yii\data\ArrayDataProvider;

class ReportOrderSearch extends Model
{
    public $id;
    public $date;
    public $created_date;
    public $type;
    public $typeKey;
    public $fio;
    public $email;
    public $phone;
    public $status;
    public $price;
    public $price_old;
    public $voucher;
    public $tourist_count;
    public $tourists;
    public $additional_services;
    public $request_note;
    public $date_start;
    public $date_end;
    public $agent_commission;
    public $tour_city;
    public $type_placement;
    public $type_food;
    public $guide;
    public $hotel;
    public $avia_company;
    public $type_visa;
    public $isSubAgentOrder;

    public $order_comment;

    public function rules()
    {
        return [
            [
                [
                    'id', 'date', 'type', 'fio', 'email', 'phone', 'status', 'price', 'price_old',
                    'voucher', 'tourist_count', 'additional_services', 'request_note', 'typeKey', 'date_start',
                    'date_end', 'created_date', 'order_comment', 'tourists', 'agent_commission', 'tour_city', 'type_placement',
                    'type_food', 'guide', 'hotel', 'avia_company', 'type_visa', 'is_sub_agent_order'
                ],
                'safe'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'created_date' => 'Дата заказа',
            'type' => 'Тип услуги',
            'fio' => 'Заказчик',
            'email' => 'E-Mail заказчика',
            'phone' => 'Номер заказчика',
            'date' => 'Дата тура',
            'status' => 'Статус',
            'price_old' => 'Цена клиента',
            'price' => 'К оплате партнера',
            'agent_commission' => 'Комиссия агента',
            'tourist_count' => 'Количество туристов',
            'tourists' => 'Имена туристов',
            'tour_city' => 'Город',
            'type_placement' => 'Тип размещения',
            'type_food' => 'Тип питания',
            'guide' => 'Гид',
            'hotel' => 'Отели',
            'avia_company' => 'Авиакомпания',
            'type_visa' => 'Виза',
            'additional_services' => 'Доп услуги',
            'request_note' => 'Примечание к заявке',
            'voucher' => 'Ваучер',
            'is_sub_agent_order' => 'Является ли заказом субагента'
        ];
    }

    public function search($params): ArrayDataProvider
    {
        $this->load($params);

        $tourOrderData = $this->getTourOrderData();
        $transferOrderData = $this->getTransferOrderData();
        $visaOrderData = $this->getVisaOrderData();
        $hotelOrderData = $this->getHotelOrderData();
        $aviaTicketOrderData = $this->getAviaTicketOrderData();

        $allData = array_merge($tourOrderData, $transferOrderData, $visaOrderData, $hotelOrderData, $aviaTicketOrderData);

        foreach ($allData as &$data) {
            $data['created_date'] = strtotime(str_replace('.', '-', $data['created_date']));
        }

        return new ArrayDataProvider([
            'allModels' => $allData,
            'pagination' => false,

        ]);
    }

    /**
     * @param string|bool $type
     * @return string|array
     */
    public function getTypeList($type = false)
    {
        $result = [
            'tour' => 'Тур',
            'transfer' => 'Трансфер',
            'visa' => 'Виза',
            'hotel' => 'Отель',
            'avia' => 'Авиабилет',
        ];

        return $result[$type] ?? $result;
    }

    private function getTourOrderData(): array
    {
        $tourOrder = Order::find()
            ->joinWith(['user'], true)
            ->leftJoin('sub_agent', 'sub_agent.sub_agent_id = {{%user}}.id')
            ->where(['{{%user}}.id' => Yii::$app->user->identity->id])
            ->orWhere(['sub_agent.agent_id' => Yii::$app->user->identity->id])
            ->all();

        return array_map(function ($item) {
            // Дата
            $date = date('d.m.Y', strtotime(current($item->orderItems)->model->startDate));

            //Дата создания
            $createdDate = Yii::$app->formatter->asDatetime($item->created_at, 'php:d.m.Y H:i');

            // Тип аккаунта
            if (!empty($item->user)) {
                $auth = Yii::$app->authManager;
                $roles = $auth->getRolesByUser($item->user->id);
                $roleNames = array_map(function ($role) { return $role->description; }, $roles);
                $roleNames = array_filter($roleNames);
                $roleNames = implode(', ', $roleNames);
            }

            // ФИО
            $fio = current($item->user->userDetail)['full_name']
                ?? ($item->user->userDetail->last_name . ' ' . $item->user->userDetail->first_name . ' ' . $item->user->userDetail->middle_name);

            // Телефон
            $phone = ($item->customer_phone ? $item->customer_phone : current($item->orderCustomer)->phone);

            // Статус
            $status = Order::getStatusesWithReport()[$item->status];

            // Цена
            $modelTour = current($item->orderItems)->model->modelTour;
            $price = 0;
            $priceWithSale = 0;
            $commissionForAgent = 0;
            if (!empty($modelTour)) {
                $modelTourPriceHelper = new TourPriceHelper(current($item->orderItems)->model->modelTour, [
                    'countAdults' => current($item->orderItems)->model->prepareDataForOrder['number_of_adults'],
                    'countChildren' => current($item->orderItems)->model->prepareDataForOrder['number_of_children'],
                    'countBaby' => current($item->orderItems)->model->prepareDataForOrder['number_of_baby'],
                    'idRoomTypePlacement' => current($item->orderPackage)->types_room,
                    'visaId' => current($item->orderItems)->model->tour_visa_id ?? 1,
                    'foodId' => current($item->orderItems)->model->tour_food_id ?? 1,
                ]);

                if ($item->user->isAgent() || $item->user->isSubAgent()) {
                    $price = $modelTourPriceHelper->calculateSalePrice()->getPrice();
                    $priceWithSale = $modelTourPriceHelper->calculatePriceForAgent($item->user)->getPrice();
                } else {
                    $price = $modelTourPriceHelper->calculatePrice()->getPrice();
                    $priceWithSale = $modelTourPriceHelper->calculateSalePrice()->getPrice();
                }

                $price += $item->priceAdditionalService;
                $priceWithSale += $item->priceAdditionalService;

                //Комиссия агента
                $commissionForAgent = $modelTourPriceHelper->calculateProfitForAgent()->getAgentCommision($item->user->id);
            }

            //Гиды
            $modelCurrentTourOrder = current($item->orderItems)->model->modelTour;
            $guides = '';

            if ($modelCurrentTourOrder->guide_name && $modelCurrentTourOrder->second_guide_name) {
                $guides = $modelCurrentTourOrder->guide_name . ', ' . $modelCurrentTourOrder->second_guide_name;
            } elseif ($modelCurrentTourOrder->guide_name) {
                $guides = $modelCurrentTourOrder->guide_name;
            } elseif ($modelCurrentTourOrder->second_guide_name) {
                $guides = $modelCurrentTourOrder->second_guide_name;
            } elseif (empty($modelCurrentTourOrder->guide_name) && empty($modelCurrentTourOrder->second_guide_name)) {
                $guides = '-';
            }

            //Город
            $modelTourCity = $item->tourCore->tourCoreCityFrom;
            $cities = [];

            foreach ($modelTourCity as $tourCityItem) {
                $cityName = $tourCityItem->city->title;
                $cities[] = $cityName;
            }

            $currentCity = implode(', ', $cities);

            //Отели
            $modelTourHotel = $item->tourCore->tourHotels;
            $hotels = [];

            foreach ($modelTourHotel as $tourHotelItem) {
                $hotelName = $tourHotelItem->hotel->title;
                $hotels[] = $hotelName;
            }

            $hotelsWithCurrentTour = implode(', ', $hotels);

            //Авиакомпании
            $modelCurrentTourAirline = current($item->orderItems)->model->modelTour->tourAirline;
            $airlines = [];

            if (!empty($modelCurrentTourAirline)) {
                foreach ($modelCurrentTourAirline as $tourAirlineItem) {
                    $airlineName = $tourAirlineItem->company_name;
                    $airlines[] = $airlineName;
                }

                $airlinesWithCurrentTour = implode(', ', $airlines);
            } else {
                $airlinesWithCurrentTour = '-';
            }

            //Является ли заказом субагента
            $isSubAgentOrder = !empty($item->user_id) && $item->user_id !== Yii::$app->user->identity->id;

            // Ваучер
            $voucher = null;
            if (in_array($item->status, [Order::STATUS_PAID, Order::STATUS_DONE])) {
                $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/vouchers/$item->id/voucher.pdf";
                $voucher = Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;', 'target' => '_blank']);
            }

            // Доп улуги
            $modelAdditionalService = new AdditionalService();
            $modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard('tour', $item->id);
            $modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer('tour', $item->id);
            $modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain('tour', $item->id);

            $additionalServices = [];

            foreach ($modelOrdersAddServiceStandard as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTransfer as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTrain as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            $additionalServices = implode(', ', $additionalServices);

            // Примичание к заявке
            $orderNote = [];
            foreach ($item->orderNote as $itemOrderNote) {
                $orderNote[] = $itemOrderNote->note;
            }

            if (empty(current($item->orderItems))) {
                return [];
            }

            return [
                'id' => $item->id,
                'created_date' => $createdDate,
                'date' => $date,
                'type' => 'Тур',
                'typeKey' => 'tour',
                'fio' => $fio,
                'email' => $item->user->email ?? null,
                'phone' => $phone,
                'status' => $status,
                'price' => Yii::$app->formatter->asCurrency($priceWithSale, 'USD'),
                'price_old' => Yii::$app->formatter->asCurrency($price, 'USD'),
                'agent_commission' => is_numeric($commissionForAgent) ? Yii::$app->formatter->asCurrency($commissionForAgent, 'USD') : '-',
                'tour_city' => $currentCity,
                'type_placement' => current($item->orderPackage)->typesRoomNameX,
                'type_food' => current($item->orderItems)->model->modelTour->getFoodArrayForDropdown(current($item->orderItems)->model->tour_food_id),
                'guide' => $guides,
                'hotel' => $hotelsWithCurrentTour,
                'avia_company' => $airlinesWithCurrentTour,
                'type_visa' => current($item->orderItems)->model->modelTour->getVisaArrayForDropdown(current($item->orderItems)->model->tour_visa_id),
                'voucher' => $voucher,
                'tourist_count' => count($item->orderTourist),
                'tourists' => $item->orderTourist,
                'additional_services' => $additionalServices,
                'request_note' => implode(', ', $orderNote),
                'is_sub_agent_order' => $isSubAgentOrder ? true : false,
            ];
        }, $tourOrder);
    }

    private function getTransferOrderData(): array
    {
        $transferOrder = TransferOrder::find()
            ->joinWith(['user'], true)
            ->leftJoin('sub_agent', 'sub_agent.sub_agent_id = {{%user}}.id')
            ->where(['{{%user}}.id' => Yii::$app->user->identity->id])
            ->orWhere(['sub_agent.agent_id' => Yii::$app->user->identity->id])
            ->all();

        return array_map(function ($item) {
            // Дата
            $date = date('d.m.Y', strtotime($item->date));

            //Дата создания
            $createdDate = Yii::$app->formatter->asDatetime($item->created_at, 'php:d.m.Y H:i');

            // Тип аккаунта
            if (!empty($item->user)) {
                $auth = Yii::$app->authManager;
                $roles = $auth->getRolesByUser($item->user->id);
                $roleNames = array_map(function ($role) { return $role->description; }, $roles);
                $roleNames = array_filter($roleNames);
                $roleNames = implode(', ', $roleNames);
            }

            // ФИО
            $fio = current($item->user->userDetail)['full_name']
                ?? ($item->user->userDetail->last_name . ' ' . $item->user->userDetail->first_name . ' ' . $item->user->userDetail->middle_name);

            // Телефон
            $phone = $item->phone;

            // Статус
            $status = TransferOrder::getStatusesWithReport()[$item->status];

            // Цена
            $price = Yii::$app->formatter->asCurrency($item->fullPrice, 'USD');

            // Цена старая
            $priceOld = $item->price + $item->getPriceAdditionalService();
            $priceOld = Yii::$app->formatter->asCurrency($priceOld, 'USD');

            // Коммисия агента
            $agentCommission = $item->transfer->getAgentEarn($item->price, $item->user);
            $agentCommission = Yii::$app->formatter->asCurrency($agentCommission, 'USD');

            //Является ли заказом субагента
            $isSubAgentOrder = !empty($item->user_id) && $item->user_id !== Yii::$app->user->identity->id;

            // Ваучер
            $voucher = null;
            if (in_array($item->status, [Order::STATUS_PAID, Order::STATUS_DONE])) {
                $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/transfer/vouchers/$item->id/voucher.pdf";
                $voucher = Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;', 'target' => '_blank']);
            }

            // Доп улуги
            $modelAdditionalService = new AdditionalService();
            $modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard('transfer', $item->id);
            $modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer('transfer', $item->id);
            $modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain('transfer', $item->id);

            $additionalServices = [];

            foreach ($modelOrdersAddServiceStandard as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTransfer as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTrain as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            $additionalServices = implode(', ', $additionalServices);

            return [
                'id' => $item->id,
                'created_date' => $createdDate,
                'date' => $date,
                'type' => 'Трансфер',
                'typeKey' => 'transfer',
                'type_account' => $roleNames,
                'fio' => $fio,
                'email' => $item->user->email ?? null,
                'phone' => $phone,
                'status' => $status,
                'price' => $price,
                'price_old' => $priceOld,
                'agent_commission' => $agentCommission,
                'tour_city' => '-',
                'type_placement' => '-',
                'type_food' => '-',
                'guide' => '-',
                'hotel' => '-',
                'avia_company' => '-',
                'type_visa' => '-',
                'voucher' => $voucher,
                'tourist_count' => '-',
                'tourists' => $item->last_name . ' ' . $item->first_name,
                'additional_services' => $additionalServices,
                'request_note' => $this->request_note,
                'order_comment' => $item->orderComment->comment ?? null,
                'is_sub_agent_order' => $isSubAgentOrder ? true : false,
            ];
        }, $transferOrder);
    }

    private function getVisaOrderData(): array
    {
        $visaOrder = VisaOrder::find()
            ->joinWith(['user'], true)
            ->leftJoin('sub_agent', 'sub_agent.sub_agent_id = {{%user}}.id')
            ->where(['{{%user}}.id' => Yii::$app->user->identity->id])
            ->orWhere(['sub_agent.agent_id' => Yii::$app->user->identity->id])
            ->all();

        return array_map(function ($item) {
            // Дата
            $date = date('d.m.Y', strtotime($item->date));

            //Дата создания
            $createdDate = Yii::$app->formatter->asDatetime($item->created_at, 'php:d.m.Y H:i');

            // Тип аккаунта
            if (!empty($item->user)) {
                $auth = Yii::$app->authManager;
                $roles = $auth->getRolesByUser($item->user->id);
                $roleNames = array_map(function ($role) { return $role->description; }, $roles);
                $roleNames = array_filter($roleNames);
                $roleNames = implode(', ', $roleNames);
            }

            // ФИО
            $fio = current($item->user->userDetail)['full_name']
                ?? ($item->user->userDetail->last_name . ' ' . $item->user->userDetail->first_name . ' ' . $item->user->userDetail->middle_name);

            // Телефон
            $phone = $item->user->userDetail->phone ?? null;

            // Статус
            $status = VisaOrder::getStatusesWithReport()[$item->status];

            $agentCommission = '-';
            if ($item->user->isAgent() || $item->user->isSubAgent()) {
                // Цена
                $price = Yii::$app->formatter->asCurrency($item->fullPrice, 'USD');

                // Цена старая
                $priceOld = $item->price + $item->getPriceAdditionalService();
                $priceOld = Yii::$app->formatter->asCurrency($priceOld, 'USD');

                // Коммисия агента
                $agentCommission = $item->visaView->getAgentEarn($item->price, $item->user->id) * $item->people_count;
                $agentCommission = Yii::$app->formatter->asCurrency($agentCommission, 'USD');
            } else {
                // Цена
                $price = Yii::$app->formatter->asCurrency($item->fullPrice, 'USD');

                // Цена старая
                $priceOld = Yii::$app->formatter->asCurrency($item->clientFullPrice, 'USD');
            }

            //Является ли заказом субагента
            $isSubAgentOrder = !empty($item->user_id) && $item->user_id !== Yii::$app->user->identity->id;

            // Ваучер
            $voucher = null;
            if (in_array($item->status, [Order::STATUS_PAID, Order::STATUS_DONE])) {
                $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/visa/vouchers/$item->id/voucher.pdf";
                $voucher = Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;', 'target' => '_blank']);
            }

            // Доп улуги
            $modelAdditionalService = new AdditionalService();
            $modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard('visa', $item->id);
            $modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer('visa', $item->id);
            $modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain('visa', $item->id);

            $additionalServices = [];

            foreach ($modelOrdersAddServiceStandard as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTransfer as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTrain as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            $additionalServices = implode(', ', $additionalServices);

            return [
                'id' => $item->id,
                'created_date' => $createdDate,
                'date' => $date,
                'type' => 'Виза',
                'typeKey' => 'visa',
                'type_account' => $roleNames,
                'fio' => $fio,
                'email' => $item->user->email ?? null,
                'phone' => $phone,
                'status' => $status,
                'price' => $price,
                'price_old' => $priceOld,
                'agent_commission' => $agentCommission,
                'tour_city' => '-',
                'type_placement' => '-',
                'type_food' => '-',
                'guide' => '-',
                'hotel' => '-',
                'avia_company' => '-',
                'type_visa' => '-',
                'voucher' => $voucher,
                'tourist_count' => $item->people_count,
                'tourists' => $item->orderPersons,
                'additional_services' => $additionalServices,
                'request_note' => $this->request_note,
                'order_comment' => $item->orderComment->comment ?? null,
                'is_sub_agent_order' => $isSubAgentOrder ? true : false,
            ];
        }, $visaOrder);
    }

    private function getHotelOrderData(): array
    {
        $hotelOrder = HotelOrder::find()
            ->joinWith(['user'], true)
            ->leftJoin('sub_agent', 'sub_agent.sub_agent_id = {{%user}}.id')
            ->where(['{{%user}}.id' => Yii::$app->user->identity->id])
            ->orWhere(['sub_agent.agent_id' => Yii::$app->user->identity->id])
            ->all();

        return array_map(function ($item) {
            // Дата
            $date = date('d.m.Y', strtotime($item->date_from));

            //Дата создания
            $createdDate = Yii::$app->formatter->asDatetime($item->created_at, 'php:d.m.Y H:i');

            // Тип аккаунта
            if (!empty($item->user)) {
                $auth = Yii::$app->authManager;
                $roles = $auth->getRolesByUser($item->user->id);
                $roleNames = array_map(function ($role) { return $role->description; }, $roles);
                $roleNames = array_filter($roleNames);
                $roleNames = implode(', ', $roleNames);
            }

            // ФИО
            $fio = current($item->user->userDetail)['full_name']
                ?? ($item->user->userDetail->last_name . ' ' . $item->user->userDetail->first_name . ' ' . $item->user->userDetail->middle_name);

            // Телефон
            $phone = $item->user->userDetail->phone ?? null;

            // Статус
            $status = HotelOrder::getStatusesWithReport()[$item->status];

            // Цена
            $price = Yii::$app->formatter->asCurrency($item->price, 'USD');

            // Цена старая
            $priceOld = $price;

            //Является ли заказом субагента
            $isSubAgentOrder = !empty($item->user_id) && $item->user_id !== Yii::$app->user->identity->id;

            // Доп улуги
            $modelAdditionalService = new AdditionalService();
            $modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard('hotel', $item->id);
            $modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer('hotel', $item->id);
            $modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain('hotel', $item->id);

            $additionalServices = [];

            foreach ($modelOrdersAddServiceStandard as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTransfer as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTrain as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            $additionalServices = implode(', ', $additionalServices);

            // Количество туристов
            $touristCount = array_sum(array_column($item->hotelOrderRooms, 'person'));

            // Ваучер
            $voucher = null;
            if (in_array($item->status, [Order::STATUS_PAID, Order::STATUS_DONE])) {
                $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/hotel/vouchers/$item->id/voucher.pdf";
                $voucher = Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;', 'target' => '_blank']);
            }

            return [
                'id' => $item->id,
                'created_date' => $createdDate,
                'date' => $date,
                'type' => 'Отель',
                'typeKey' => 'hotel',
                'type_account' => $roleNames,
                'fio' => $fio,
                'email' => $item->user->email ?? null,
                'phone' => $phone,
                'status' => $status,
                'price' => $price,
                'price_old' => $priceOld,
                'agent_commission' => '-',
                'tour_city' => '-',
                'type_placement' => '-',
                'type_food' => '-',
                'guide' => '-',
                'hotel' => '-',
                'avia_company' => '-',
                'type_visa' => '-',
                'voucher' => $voucher,
                'tourist_count' => $touristCount,
                'tourists' => $item->last_name . ' ' . $item->first_name,
                'additional_services' => $additionalServices,
                'request_note' => $this->request_note,
                'order_comment' => $item->orderComment->comment ?? null,
                'is_sub_agent_order' => $isSubAgentOrder ? true : false,
            ];
        }, $hotelOrder);
    }

    private function getAviaTicketOrderData(): array
    {
        $aviaOrder = AviaTicketOrder::find()
            ->joinWith(['user'], true)
            ->leftJoin('sub_agent', 'sub_agent.sub_agent_id = {{%user}}.id')
            ->where(['{{%user}}.id' => Yii::$app->user->identity->id])
            ->orWhere(['sub_agent.agent_id' => Yii::$app->user->identity->id])
            ->andWhere(['is', '{{%avia_ticket_orders}}.deleted_at', new \yii\db\Expression('null')])
            ->all();

        return array_map(function ($item) {
            // Дата
            $date = date('d.m.Y', strtotime($item->aviaTicket->time_departure));

            //Дата создания
            $createdDate = Yii::$app->formatter->asDatetime($item->created_at, 'php:d.m.Y H:i');

            // Тип аккаунта
            if (!empty($item->user)) {
                $auth = Yii::$app->authManager;
                $roles = $auth->getRolesByUser($item->user->id);
                $roleNames = array_map(function ($role) { return $role->description; }, $roles);
                $roleNames = array_filter($roleNames);
                $roleNames = implode(', ', $roleNames);
            }

            // ФИО
            $fio = current($item->user->userDetail)['full_name']
                ?? ($item->user->userDetail->last_name . ' ' . $item->user->userDetail->first_name . ' ' . $item->user->userDetail->middle_name);

            // Телефон
            $phone = $item->user->userDetail->phone ?? null;

            // Статус
            $status = AviaTicketOrder::getStatusesWithReport()[$item->status];

            // Цена
            if ($item->user->isAgent() || $item->user->isSubAgent()) {
                $priceOld = $item->price + $item->getPriceAdditionalService();
                $price = $item->aviaTicket->getAgentPrice($item->aviaTicketBack) + $item->getPriceAdditionalService();
            } else {
                if (($item->priceWithSale < $item->price) && $item->priceWithSale > 0) {
                    $priceOld = $item->price + $item->getPriceAdditionalService();
                    $price = $item->priceWithSale + $item->getPriceAdditionalService();
                } else {
                    $price = $item->price + $item->getPriceAdditionalService();
                    $priceOld = $item->price + $item->getPriceAdditionalService();
                }
            }

            // Коммисия агента
            $agentCommission = '-';
            if ($item->user->isAgent() || $item->user->isSubAgent()) {
                if ($item->aviaTicket->bigTicket) {
                    $agentCommission = $item->aviaTicket->getCommissionAgentRoundTrip($item->user->id);
                } else {
                    $agentCommission = $item->aviaTicket->getCommissionAgentOneWay();
                }

                $agentCommission = Yii::$app->formatter->asCurrency($agentCommission, 'USD');
            }

            //Является ли заказом субагента
            $isSubAgentOrder = !empty($item->user_id) && $item->user_id !== Yii::$app->user->identity->id;

            // Ваучер
            $voucher = null;
            if (in_array($item->status, [Order::STATUS_PAID, Order::STATUS_DONE])) {
                $downloadLinkVoucher = Yii::$app->params['frontSite'] . "/uploads/avia/vouchers/$item->id/voucher.pdf";
                $voucher = Html::a('Скачать', $downloadLinkVoucher, ['class' => 'btn-success', 'style' => 'padding: 10px;', 'target' => '_blank']);
            }

            // Доп улуги
            $modelAdditionalService = new AdditionalService();
            $modelOrdersAddServiceStandard = $modelAdditionalService->getOrdersAddServiceStandard('avia', $item->id);
            $modelOrdersAddServiceTransfer = $modelAdditionalService->getOrdersAddServiceTransfer('avia', $item->id);
            $modelOrdersAddServiceTrain = $modelAdditionalService->getOrdersAddServiceTrain('avia', $item->id);

            $additionalServices = [];

            foreach ($modelOrdersAddServiceStandard as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTransfer as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            foreach ($modelOrdersAddServiceTrain as $itemAdditionalService) {
                $additionalServices[] = $itemAdditionalService->additionalService->name;
            }

            $additionalServices = implode(', ', $additionalServices);

            return [
                'id' => $item->id,
                'created_date' => $createdDate,
                'date' => $date,
                'type' => 'Авиабилет',
                'typeKey' => 'avia',
                'type_account' => $roleNames,
                'fio' => $fio,
                'email' => $item->user->email ?? null,
                'phone' => $phone,
                'status' => $status,
                'price' => Yii::$app->formatter->asCurrency($price, 'USD'),
                'price_old' => !empty($priceOld) ? Yii::$app->formatter->asCurrency($priceOld, 'USD') : '',
                'agent_commission' => $agentCommission,
                'tour_city' => '-',
                'type_placement' => '-',
                'type_food' => '-',
                'guide' => '-',
                'hotel' => '-',
                'avia_company' => '-',
                'type_visa' => '-',
                'voucher' => $voucher,
                'tourist_count' => count($item->aviaTicketOrderTourists),
                'tourists' => $item->aviaTicketOrderTourists,
                'additional_services' => $additionalServices,
                'request_note' => $item->note,
                'order_comment' => $item->orderComment->comment ?? null,
                'is_sub_agent_order' => $isSubAgentOrder ? true : false,
            ];
        }, $aviaOrder);
    }
}
?>