<?php


namespace backend\controllers;


use backend\models\SocialSettings;
use common\models\RBAC;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class SocialController extends Controller
{
    function actions()
    {
        return [
            'update-social' => [
                'class' => 'pheme\settings\SettingsAction',
                'modelClass' => SocialSettings::class,
                'section' => 'social',
                'viewName' => 'social',
            ],
        ];
    }

    public function beforeAction($action)
    {
        /**
         * Need to make sure the settings module init
         * Without this give error after save settings
         */
        if ($action->id == 'update-social') {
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
                        'roles' => [RBAC::ROLE_DEVELOPER, RBAC::ROLE_OWNER]
                    ]
                ],
            ],
        ];
    }

}