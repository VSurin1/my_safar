<?php

namespace backend\controllers\transfer;

use Yii;
use common\models\RBAC;
use yii\web\Controller;
use common\models\transfer\Transfer;
use common\models\Options;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * GuideController for value option of guide
 */
class GuideController extends Controller
{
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
        ];
    }

    /**
     * Set price for guide of transfer
     * @return mixed
     */
    public function actionIndex()
    {
        $model = new Transfer();
        $modelOptions = Options::findOne(['name' => $model::OPTION_NAME_GUIDE_AMOUNT]);
        if (
            $modelOptions->load(Yii::$app->request->post())
            && yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_TRANSFER)
            && $modelOptions->save()
        ) {
            Yii::$app->session->setFlash('success', ['title' => 'Цена поменялась']);
        }

        return $this->render('index', ['model' => $model, 'modelOptions' => $modelOptions]);
    }
}
