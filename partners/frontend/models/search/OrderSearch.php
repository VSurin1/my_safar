<?php

namespace partners\frontend\models\search;

use frontend\models\PartnerTeamMember;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Order;
use common\models\Tour;
use Yii;

/**
 * Order represents the model behind the search form of `common\models\Order`.
 *
 * @property string $statusColor
 */
class OrderSearch extends Order
{
    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $modelPartnerTeamMember = PartnerTeamMember::find()->where(['member_id' => Yii::$app->user->id])->one();

        $query = Order::find()
            ->leftJoin('order_item', 'order_item.order_id = order.id')
            ->leftJoin('tour', 'tour.id = JSON_UNQUOTE(JSON_EXTRACT(order_item.data, "$.tours.id"))')
            ->leftJoin('tour_core', 'tour_core.id = tour.tour_core_id')
            ->leftJoin('package', 'package.id = tour_core.package_id');

        if ($modelPartnerTeamMember) {
            $query->where(['tour_core.partner_id' => $modelPartnerTeamMember->partner_id]);
            $query->andWhere(['order.email' => $modelPartnerTeamMember->member->email]);
        } else {
            $query->where(['tour_core.partner_id' => Yii::$app->user->id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {            
            return $dataProvider;
        }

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

        return $dataProvider;
    }

    public function getStatusColor()
    {
        switch ($this->status) {
            case self::STATUS_WAIT_MODERATOR:
            case self::STATUS_CANCEL:
                return '#b9b9b9';
            case self::STATUS_WAIT_PAID:
            case self::STATUS_WAIT_CONFIRM_EMAIL:
                return '#ffc107';
            case self::STATUS_CONFIRMED:
                return '#ec0707';
            case self::STATUS_PAID:
                return '#17a00e';
            case self::STATUS_DONE:
                return '#0dcaf0';
            default:
                return false;
        }
    }
}
