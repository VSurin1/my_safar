<?php

namespace backend\controllers\transfer;

use common\models\CountryType;
use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use common\models\RBAC;
use yii\filters\AccessControl;
use backend\models\search\Country as CountrySearch;

/**
 * CountryController implements the CRUD actions for TransferCountry model.
 */
class CountryController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all TransferCountry models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CountrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, ['{{%country_type}}.type' => CountryType::TYPE_VISA]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}
