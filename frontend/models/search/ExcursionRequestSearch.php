<?php

namespace frontend\models\search;

use Yii;
use yii\data\ActiveDataProvider;
use common\models\ExcursionRequest;
use common\models\Excursion;


class ExcursionRequestSearch extends ExcursionRequest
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
        $query = ExcursionRequest::find()->joinWith('excursion');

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
            'email' => Yii::$app->user->identity->email,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['OR',
            ['AND', [
                'excursion.is_deleted' => Excursion::IS_DELETED],
                ['excursion_requests.status' => [ExcursionRequest::STATUS_PAID, ExcursionRequest::STATUS_DONE]]
            ],
            ['AND', ['is', 'excursion.is_deleted', new \yii\db\Expression('null')]],
        ]);

        return $dataProvider;
    }
}