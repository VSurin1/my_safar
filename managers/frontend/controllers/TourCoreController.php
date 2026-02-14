<?php

namespace managers\frontend\controllers;

use common\models\City;
use common\models\Tour;
use common\models\tour\TourAirline;
use common\models\tour\TourBasketInfoAdditionally;
use common\models\tour\TourBasketInfoBenefit;
use common\models\tour\TourBasketInfoFlight;
use common\models\tour\TourCoreCityFrom;
use common\models\tour\TourCoreCityTo;
use common\models\tour\TourCoreCountryFrom;
use common\models\tour\TourCoreCountryTo;
use common\models\tour\TourCoreGallery;
use common\models\tour\TourCoreProgram;
use common\models\tour\TourCoreVoucherInfo;
use common\models\tour_flight\TourFlightArrival;
use common\models\tour_flight\TourFlightDeparture;
use common\models\TourAccommodation;
use common\models\TourCore;
use common\models\TourHotel;
use common\models\DynamicFormModel;
use common\models\TourTransport;
use managers\frontend\models\search\TourCoreSearch;
use yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use kartik\depdrop\DepDropAction;
use yii\web\UploadedFile;

/**
 * Управление турами
 */
class TourCoreController extends Controller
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
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $this->view->title = 'Все туры партнеров';

        $searchModel = new TourCoreSearch();
        $dataProvider = $searchModel->search(yii::$app->request->queryParams);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionListNew()
    {
        $this->view->title = 'Утверждение новых туров партнеров';

        $searchModel = new TourCoreSearch();
        $dataProvider = $searchModel->search(yii::$app->request->queryParams, $searchModel::STATUS_WAIT_ACCEPT);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TourCore model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->renderPartial('view', [
            'model' => $this->findTourCoreModel($id),
        ]);
    }

    public function actionReject($tourCoreId)
    {
        $tourCoreModel = $this->findTourCoreModel($tourCoreId);

        $tourCoreModel->status = $tourCoreModel::STATUS_ADMIN_REJECT;
        $tourCoreModel->save();
        Yii::$app->session->addFlash('success', 'Успех');

        return $this->redirect(['/tour-core/index/']);
    }

    public function actionConfirm($tourCoreId)
    {
        $tourCoreModel = $this->findTourCoreModel($tourCoreId);

        $tourCoreModel->status = $tourCoreModel::STATUS_PUBLISHED;
        $tourCoreModel->save();
        Yii::$app->session->addFlash('success', 'Успех');

        return $this->redirect(['/tour-core/index/']);
    }

    public function actionRemake($tourCoreId)
    {
        $tourCoreModel = $this->findTourCoreModel($tourCoreId);

        if ($tourCoreModel->load(Yii::$app->request->post())) {
            $tourCoreModel->status = $tourCoreModel::STATUS_NEED_EDIT;
            $tourCoreModel->save();
            Yii::$app->session->addFlash('success', 'Успех');
        }

        return $this->redirect(['/tour-core/index/']);
    }

    public function actionViewRemakeModalForm($tourCoreId)
    {
        $model = TourCore::findOne($tourCoreId);
        return $this->renderPartial('partials/popup/form-remake-tour', [
            'model' => $model,
        ]);
    }

    /**
     * Finds the TourCore model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TourCore the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findTourCoreModel($id)
    {
        if (($model = TourCore::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}