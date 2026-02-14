<?php

namespace frontend\models\search;

use common\models\visa\VisaView;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\visa\VisaOrder;

class VisaOrderSearch extends VisaOrder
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
        $query = VisaOrder::find()->joinWith('visaView');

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
                'visa_view.is_deleted' => VisaView::IS_DELETED],
                ['visa_order.status' => [VisaOrder::STATUS_PAID, VisaOrder::STATUS_DONE]]
            ],
            ['AND', ['is', 'visa_view.is_deleted', new \yii\db\Expression('null')]],
        ]);

        return $dataProvider;
    }
}