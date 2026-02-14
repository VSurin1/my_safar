<?php

namespace frontend\controllers;

use common\models\Contacts;
use backend\models\search\FaqSearch;
use common\models\AgentPageContent;
use common\models\SeoPages;
use frontend\components\behaviors\BootstrapBehavior;
use Yii;
use yii\web\Controller;

/**
 * Partner controller
 *
 * @method BootstrapBehavior clearAssets
 */
class AgentController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            BootstrapBehavior::class,
        ];
    }
    public function actionIndex()
    {
        $searchModel = new FaqSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $modelContact = Contacts::findOne(1);
        $modelAgentPageContent = AgentPageContent::findOne(['id' => 1]);
        $modelSeoContentWithAgentPage = SeoPages::findOne(['page' => 'agent']);
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelContact' => $modelContact,
            'modelAgentPageContent' => $modelAgentPageContent,
            'modelSeoContentWithAgentPage' => $modelSeoContentWithAgentPage
        ]);
    }
}