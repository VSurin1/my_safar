<?php

namespace frontend\models\form;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use common\models\Order;
use common\models\Tour;

class UserRequestSearchForm extends Model
{
    public $id;
    public $created_at;
    public $status;

    public function rules()
    {
        return [
            [['id'], 'integer', 'min' => 1],
            [['created_at'], 'date', 'format' => 'php:d.m.Y'],
            [['status'], 'safe'],
            [['status'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Номер заявки',
            'created_at' => 'Дата создания',
        ];
    }

    public function search($params)
    {
        $query = Order::find()
            ->leftJoin('order_item', 'order_item.order_id = order.id')
            ->innerJoin('tour', 'tour.id = JSON_UNQUOTE(JSON_EXTRACT(order_item.data, "$.id"))')
            ->leftJoin('tour_core', 'tour_core.id = tour.tour_core_id')
            ->leftJoin('package', 'package.id = tour_core.package_id')
            ->filterWhere(['is', 'fast_order_disable', new Expression('null')]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 1000,
            ],
            'sort'=> ['defaultOrder' => ['id' => SORT_DESC, 'status' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'order.id' => $this->id,
            'order.user_id' => Yii::$app->user->identity->id,
            'order.status' => $this->status,
        ]);

        $query->andFilterWhere(['OR',
            ['AND', ['tour.is_deleted' => Tour::IS_DELETED], ['order.status' => [Order::STATUS_PAID, Order::STATUS_DONE]]],
            ['AND', ['is', 'tour.is_deleted', new \yii\db\Expression('null')]],
        ]);

        $query->andFilterWhere(['OR',
            ['AND', ['tour_core.is_deleted' => Tour::IS_DELETED], ['order.status' => [Order::STATUS_PAID, Order::STATUS_DONE]]],
            ['AND', ['is', 'tour_core.is_deleted', new \yii\db\Expression('null')]],
        ]);

        $query->andFilterWhere(['OR',
            ['AND', ['package.is_deleted' => Tour::IS_DELETED], ['order.status' => [Order::STATUS_PAID, Order::STATUS_DONE]]],
            ['AND', ['is', 'package.is_deleted', new \yii\db\Expression('null')]],
        ]);

        $query->groupBy(['order.id']);

        return $dataProvider;
    }

    public function find()
    {
        $query = Order::find()->orderBy(['id' => SORT_DESC]);

        if ($this->validate()) {
            $query->andFilterWhere([
                'id' => $this->id,
                'user_id' => Yii::$app->user->identity->id,
            ]);
            if ($this->created_at) {
                $query->andFilterWhere(['>', 'created_at', strtotime($this->created_at)]);
                $query->andFilterWhere(['<', 'created_at', strtotime('+1 day', strtotime($this->created_at))]);
            }
        }

        return $query;
    }
}