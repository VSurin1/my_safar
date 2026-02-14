<?php

namespace partners\frontend\controllers\widget;

use common\models\TourCore;
use frontend\models\form\TourForm;
use yii\web\Controller;

/**
 * MainController
 */
class MainController extends Controller
{
    public function actions()
    {
        $this->layout = '/widget/main';
    }

    /**
     * @return string
     */
    public function actionIndex($site = false): string
    {
        $model = new TourForm(['type_tour' => TourCore::TYPE_TOUR_PILGRIMAGE]);

        return $this->render('index', ['model' => $model, 'site' => $site]);
    }
}