<?php

namespace backend\controllers\transfer;

use backend\models\search\City as CitySearch;
use common\models\CityType;
use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use common\models\RBAC;
use yii\filters\AccessControl;

/**
 * CityController implements the CRUD actions for TransferCity model.
 */
class CityController extends Controller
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
     * Lists all TransferCity models.
     * @return mixed
     */
    public function actionFrom()
    {
        $searchModel = new CitySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, ['{{%city_type}}.type' => CityType::TYPE_TRANSFER_FROM]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'title' => 'Города отправления трансферов',
        ]);
    }

    /**
     * Lists all TransferCity models.
     * @return mixed
     */
    public function actionTo()
    {
        $searchModel = new CitySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, ['{{%city_type}}.type' => CityType::TYPE_TRANSFER_TO]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'title' => 'Города прибытия трансферов',
        ]);
    }
}
