<?php

namespace backend\controllers\visa;

use Yii;
use common\models\RBAC;
use yii\web\Controller;
use common\models\Options;
use yii\filters\AccessControl;

/**
 * GuideController for value option of transfer
 */
class TransferController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_VISA]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
        ];
    }

    /**
     * Set price for transfer of visa
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $modelOptions = Options::findOne(['name' => Options::OPTION_NAME_VISA_TRANSFER_AMOUNT]);
        if (
            $modelOptions->load(Yii::$app->request->post())
            && yii::$app->user->can(RBAC::PERMISSION_BACKEND_MANAGE_VISA)
            && $modelOptions->save()
        ) {
            Yii::$app->session->setFlash('success', ['title' => 'Цена поменялась']);
        }

        return $this->render('index', ['modelOptions' => $modelOptions]);
    }
}
