<?php

namespace managers\frontend\controllers;

use managers\frontend\models\form\profile\UserForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

/**
 * Управление партнером
 */
class ProfileController extends Controller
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

    /**
     * Редактирование данных партнера
     *
     * @throws NotFoundHttpException
     */
    public function actionIndex(): string
    {
        $this->view->title = 'Профиль';

        $model = $this->findUserModel();

        if (
            $model->load(Yii::$app->request->post())
            && $model->userDetail->load(Yii::$app->request->post())
            && $model->uploadImg()
            && $model->save()
            && $model->userDetail->save()
        ) {
            $this->redirect(['profile/index']);
        }

        $model->attributes = array_merge($model->attributes, Yii::$app->request->post('User', []));
        return $this->render('index', ['model' => $model]);
    }

    /**
     * Метод находит модель UserForm на основе ее первичного ключа.
     * Если модель не найдена, будет сгенерировано исключение HTTP 404.
     *
     * @return UserForm загруженная модель.
     * @throws NotFoundHttpException Если модель не может быть найдена.
     */
    protected function findUserModel(): UserForm
    {
        if (($model = UserForm::findOne(['id' => Yii::$app->user->identity->id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрошенная страница не существует.');
    }
}