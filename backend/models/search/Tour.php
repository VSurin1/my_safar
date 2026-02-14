<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Tour as TourModel;
use yii\db\ActiveQuery;
use DateInterval;
use DateTime;

/**
 * Tour represents the model behind the search form of `common\models\Tour`.
 */
class Tour extends TourModel
{
    public $title;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'tour_core_id', 'status', 'number_of_seats'], 'integer'],
            [['start_date', 'start_time', 'title'], 'safe'],
            [['price'], 'number'],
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
     * @param null|ActiveQuery $query
     * @return ActiveDataProvider
     */
    public function search($params, $query = null)
    {
        if (!$query) {
            $query = TourModel::find();
        }

        $modelTourCore = TourCore::findOne($params['id']);

        if (!empty($modelTourCore) && !empty($modelTourCore->is_flight)) {
            $query->joinWith(['tourCore']);
        } else {
            $query->joinWith(['tourCore']);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'tour_core_id' => $this->tour_core_id,
            'start_date' => $this->start_date,
            '`tour`.status' => $this->status,
            '`tour`.price' => $this->price,
            '`tour`.number_of_seats' => $this->number_of_seats,
        ]);
        $query->andFilterWhere(['>=', 'start_date', date('Y-m-d')]);
        $query->andFilterWhere(['like', 'tour_core.title', $this->title]);
        $query->andFilterWhere(['is', 'tour.is_deleted', new \yii\db\Expression('null')]);

        return $dataProvider;
    }
}
