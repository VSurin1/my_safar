<?php

namespace partners\frontend\models\search;

use frontend\models\PartnerTeamMember;
use partners\frontend\models\User;
use yii\data\ActiveDataProvider;

/**
 * AgentManagerSearch represents the model behind the search form of `partners\frontend\models\User`.
 */
class AgentManagerSearch extends User
{
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search(array $params, $memberRole): ActiveDataProvider
    {
        $query = User::find()
            ->leftJoin('pa_partner_team_members', 'pa_user.id = pa_partner_team_members.member_id')
            ->where(['pa_partner_team_members.partner_id' => \Yii::$app->user->identity->id])
            ->andWhere(['pa_user.memberRole' => $memberRole])
            ->groupBy('pa_user.id');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        $this->load($params);

        return $dataProvider;
    }
}