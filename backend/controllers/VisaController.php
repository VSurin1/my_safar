<?php

namespace backend\controllers;

use backend\models\VisaSettings;
use common\models\RBAC;
use Yii;
use backend\models\search\OrderVisa as OrderVisaSearch;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;

/**
 * VisaController implements the CRUD actions for OrderVisa model.
 */
class VisaController extends Controller
{
    function actions()
    {
        return [
            'update-price' => [
                'class' => 'pheme\settings\SettingsAction',
                'modelClass' => VisaSettings::class,
                'section' => 'visa',
                'viewName' => 'visa-settings',
            ],
        ];
    }

    public function beforeAction($action)
    {
        /**
         * Need to make sure the settings module init
         * Without this give error after save settings
         */
        if ($action->id == 'update-price') {
            Yii::$app->getModule('settings')->init();
        }
        return parent::beforeAction($action);
    }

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
                        'roles' => [RBAC::PERMISSION_MANAGE_VISA]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all OrderVisa models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new OrderVisaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}
