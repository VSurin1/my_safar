<?php

namespace backend\models\search\chat;

use yii\data\ActiveDataProvider;
use common\models\chat\ChatDepartment;

/**
 * ChatDepartmentSearch represents the model behind the search form of `common\models\chat\ChatDepartment`.
 */
class ChatDepartmentSearch extends ChatDepartment
{
    /**
     * Creates data provider instance with search query applied
     *
     * @return ActiveDataProvider
     */
    public function search()
    {
        $query = ChatDepartment::find()->orderBy('type');

        return new ActiveDataProvider([
            'query' => $query,
        ]);
    }
}
