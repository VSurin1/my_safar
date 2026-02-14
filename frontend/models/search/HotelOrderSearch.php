<?php

namespace frontend\models\search;

use common\models\HotelRoom;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\hotel\HotelOrder;

class HotelOrderSearch extends HotelOrder
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'status'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = HotelOrder::find()->joinWith(['room', 'room.hotel']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 1000,
            ],
            'sort'=> ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => Yii::$app->user->identity->id,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['OR',
            ['AND', [
                'hotel_room.is_deleted' => HotelRoom::IS_DELETED],
                ['hotel_order.status' => [HotelOrder::STATUS_PAID, HotelOrder::STATUS_DONE]]
            ],
            ['AND', ['is', 'hotel_room.is_deleted', new \yii\db\Expression('null')]],
        ]);

        $query->andFilterWhere(['OR',
            ['AND', [
                'hotel.is_deleted' => HotelRoom::IS_DELETED],
                ['hotel_order.status' => [HotelOrder::STATUS_PAID, HotelOrder::STATUS_DONE]]
            ],
            ['AND', ['is', 'hotel.is_deleted', new \yii\db\Expression('null')]],
        ]);

        return $dataProvider;
    }
}