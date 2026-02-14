<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\HotelRoom as HotelRoomModel;

/**
 * HotelRoom represents the model behind the search form of `common\models\HotelRoom`.
 */
class HotelRoom extends HotelRoomModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'room_count'], 'integer'],
            [['title'], 'safe'],
            [['price', 'place_count', 'child_place_count'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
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
        $query = HotelRoomModel::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'room_count' => $this->room_count,
            'price' => $this->price,
            'place_count' => $this->place_count,
            'child_place_count' => $this->child_place_count,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}
