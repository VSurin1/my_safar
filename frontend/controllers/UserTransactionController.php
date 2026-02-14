<?php

namespace frontend\controllers;

use common\models\ExchangeRate;
use Yii;
use common\models\UserTransaction;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use frontend\models\search\UserTransaction as UserTransactionUserSearch;
use common\helpers\CurrencyHelper;

/**
 * UserTransactionController implements the CRUD actions for UserTransaction model.
 */
class UserTransactionController extends Controller
{
    public function actions()
    {
        $this->layout = 'adminlte/main';
    }

    /**
     * Lists all UserTransaction models.
     * @return mixed
     */
    public function actionIndex()
    {
        $modelExchangeRate = ExchangeRate::find()
            ->where(['slug' => ['kzt', 'rub', 'kgs', 'uzs']])
            ->indexBy('slug')
            ->all();

        $searchModel = new UserTransactionUserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'modelExchangeRate' => $modelExchangeRate,
            'model' => new UserTransaction(),
        ]);
    }

    public function actionConvertToCurrentCurrency()
    {
        Yii::$app->response->format = Yii::$app->response::FORMAT_JSON;

        $price = Yii::$app->request->post('price');
        $withSymbol = Yii::$app->request->post('withSymbol');

        return CurrencyHelper::convertToCurrentCurrency($price, $withSymbol);
    }

    /**
     * Finds the UserTransaction model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UserTransaction the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UserTransaction::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
