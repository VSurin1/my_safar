<?php

namespace backend\models\search\agent;

use common\helpers\CurrencyHelper;
use common\models\Order;
use common\models\OrderAgentReport;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class OrderAgentReportSearch extends Model
{
    public $id;
    public $order_id;
    public $price;
    public $ticket;
    public $visa;
    public $insurance;
    public $apartment;
    public $transfer;
    public $other;
    public $agency_reward;
    public $status;
    public $date_start;
    public $date_end;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'order_id'], 'integer'],
            [['status', 'date_start', 'date_end'], 'safe'],
            [['ticket', 'visa', 'insurance', 'apartment', 'transfer', 'other', 'price', 'agency_reward'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    public function attributeLabels()
    {
        return [
            'order_id' => 'ID',
            'price' => 'Цена',
            'ticket' => 'Авиабилеты',
            'visa' => 'Виза',
            'insurance' => 'Страховка',
            'apartment' => 'Проживание',
            'transfer' => 'Трансфер',
            'other' => 'Прочие расходы',
            'agency_reward' => 'Агентское вознаграждение',
            'status' => 'Статус',
        ];
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search($params, $pageSize = 30)
    {
        $filter = $params['ReportOrderSearch'] ?? [];
        $query = Order::find()->select('id')->where(['status' => 5]);
        $orderIds = $query->column();

        $results = [];

        foreach ($orderIds as $orderId) {
            $order = Order::findOne($orderId);
            $price = $order->getPrice();
            $price = CurrencyHelper::convertCurrency($price, 'usd', 'kgs');

            $tourName = $order->tourCore->title;

            $timeDeparture = $order->orderItems[0]->model->modelTour->tourAirline[0]->time_departure ?? null;

            if (!empty($filter['date_start']) && !empty($filter['date_end'])) {
                if (!$this->isDateInRangeTimestamp($filter['date_start'], $filter['date_end'], $timeDeparture)) {
                    continue;
                }
            }

            $existingReport = OrderAgentReport::findOne(['order_id' => $orderId]);

            if (!empty(current($order->user->userDetail)['full_name'])) {
                $customer = (current($order->user->userDetail)['full_name']);
            } else {
                $customer = ($order->user->userDetail->last_name . ' ' . $order->user->userDetail->first_name . ' ' . $order->user->userDetail->middle_name);
            }

            if ($existingReport) {
                $existingReport->price = $price;
                $existingReport->tour_name = $tourName;
                $existingReport->time_departure = $timeDeparture;
                $existingReport->customer = $customer;
                $results[] = $existingReport;
            } else {
                $emptyReport = new OrderAgentReport();
                $emptyReport->order_id = $orderId;
                $emptyReport->id = null;
                $emptyReport->ticket = null;
                $emptyReport->visa = null;
                $emptyReport->insurance = null;
                $emptyReport->apartment = null;
                $emptyReport->transfer = null;
                $emptyReport->other = null;
                $emptyReport->agency_reward = null;
                $emptyReport->status = null;
                $emptyReport->price = $price;
                $emptyReport->tour_name = $tourName;
                $emptyReport->time_departure = $timeDeparture;
                $emptyReport->customer = $customer;
                $results[] = $emptyReport;
            }
        }

        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $results,
            'sort' => [
                'defaultOrder' => ['status' => SORT_ASC],
                'attributes' => [
                    'id',
                    'price',
                    'order_id',
                    'ticket',
                    'visa',
                    'insurance',
                    'apartment',
                    'transfer',
                    'other',
                    'agency_reward',
                    'status'
                ]
            ],
            'pagination' => $pageSize === false ? false : ['pageSize' => $pageSize],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if ($this->id || $this->order_id || $this->ticket || $this->visa || $this->apartment || $this->other || $this->status) {
            $filteredResults = array_filter($results, function($model) {
                $match = true;

                if ($this->id && $model->id != $this->id) $match = false;
                if ($this->order_id && $model->order_id != $this->order_id) $match = false;
                if ($this->ticket && $model->ticket != $this->ticket) $match = false;
                if ($this->visa && $model->visa != $this->visa) $match = false;
                if ($this->apartment && $model->apartment != $this->apartment) $match = false;
                if ($this->other && $model->other != $this->other) $match = false;
                if ($this->status && strpos($model->status, $this->status) === false) $match = false;

                return $match;
            });

            $dataProvider->allModels = array_values($filteredResults);
        }

        return $dataProvider;
    }

    function isDateInRangeTimestamp($dateStart, $dateEnd, $checkDate): bool
    {
        $startTimestamp = strtotime(str_replace('.', '-', $dateStart) . ' 00:00:00');
        $endTimestamp = strtotime(str_replace('.', '-', $dateEnd) . ' 23:59:59');

        $checkTimestamp = strtotime($checkDate);

        return $checkTimestamp >= $startTimestamp && $checkTimestamp <= $endTimestamp;
    }
}