<?php


namespace backend\models\search;

use common\models\ExcursionRequest as ExcursionRequestModel;
use yii\base\BaseObject;
use yii\base\Exception;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;

class ExcursionRequest extends ExcursionRequestModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status'], 'integer'],
            [['date','users', 'name', 'email', 'phone'], 'string'],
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
        $query = ExcursionRequestModel::find();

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
            'excursion_id' => $this->excursion_id,
        ]);

        $query->andFilterWhere(['like', 'users', $this->users]);
        $query->andFilterWhere(['like', 'name', $this->name]);
        $query->andFilterWhere(['like', 'email', $this->email]);
        $query->andFilterWhere(['like', 'phone', $this->phone]);
        $query->andFilterWhere(['like', 'status', $this->status]);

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