<?php


namespace backend\models\search;

use common\models\InstallmentOrder as InstallmentOrderModel;
use yii\base\BaseObject;
use yii\base\Exception;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;

class Installment extends InstallmentOrderModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['sum_installment', 'months_installment', 'first_name', 'last_name', 'email', 'phone', 'passport_photo', 'name_tour', 'price_tour'], 'string'],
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
        $query = InstallmentOrderModel::find();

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
        ]);

        $query->andFilterWhere(['like', 'first_name', $this->first_name]);
        $query->andFilterWhere(['like', 'last_name', $this->last_name]);
        $query->andFilterWhere(['like', 'email', $this->email]);
        $query->andFilterWhere(['like', 'phone', $this->phone]);
        $query->andFilterWhere(['like', 'name_tour', $this->name_tour]);
        $query->andFilterWhere(['like', 'price_tour', $this->price_tour]);
        $query->andFilterWhere(['like', 'sum_installment', $this->sum_installment]);
        $query->andFilterWhere(['like', 'months_installment', $this->months_installment]);

        return $dataProvider;
    }

    /**
     * This method change status to confirmed and save the model
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function confirm()
    {
        if ($this->status == self::STATUS_WAIT_MODERATOR) {
            $this->status = self::STATUS_WAIT_PAID;
            if (!$this->save(false)) {
                $this->saveStatusError();
            }
        } else {
            throw new ForbiddenHttpException('Только заявка со статусом "' . self::getStatuses()[self::STATUS_WAIT_MODERATOR] . '" может быть подтверждена.');
        }
    }

    private function saveStatusError()
    {
        throw new Exception('Неизвестная ошибка при изменении статуса заказа.');
    }

}