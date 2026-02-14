<?php


namespace frontend\controllers;


use common\models\Page;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\Cookie;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class PageController extends Controller
{
    /**
     * @param $slug
     * @return string
     * @throws NotFoundHttpException
     * @throws \yii\base\InvalidConfigException
     */
    public function actionView($slug)
    {
        if (Yii::$app->request->getUrl() != Url::to(['/page/view', 'slug' => $slug])) {
            return $this->redirect(['/page/view', 'slug' => $slug], 301);
        }
        $model = Page::find()->where(['slug' => $slug, 'enable' => true])->one();
        if (!$model) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        return $this->render(($model->template !== null ? $model->template : 'default'), [
            'model' => $model,
        ]);
    }

    public function actionFlightSwitch()
    {
        $switch = Yii::$app->request->get('flight_switch');

        $cookie = new Cookie([
            'name' => 'flight_switch',
            'value' => $switch == 'true' ? 1 : 0,
            'expire' => time() + 3600,
        ]);

        Yii::$app->response->cookies->add($cookie);
        Yii::$app->response->format = Response::FORMAT_JSON;
        $data = ['status' => true];

        return $data;
    }
}