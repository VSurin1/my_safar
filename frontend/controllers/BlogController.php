<?php

namespace frontend\controllers;

use Yii;
use common\models\blog\BlogArticle;
use common\models\blog\BlogArticleContent;
use frontend\models\search\blog\BlogArticleSearch;
use common\models\blog\BlogSettings;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\AccessControl;
use common\models\RBAC;

class BlogController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new BlogArticleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $modeBlogSettings = BlogSettings::findOne(['type' => BlogSettings::TYPE_MAIN]);

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'count' => $dataProvider->getCount(),
                'view' => $this->renderAjax('index-ajax', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'modeBlogSettings' => $modeBlogSettings ?? new BlogSettings(),
                ])
            ];
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modeBlogSettings' => $modeBlogSettings ?? new BlogSettings(),
            'lastArticles' => $this->getLastArticles(5),
        ]);
    }

    /**
     * @param $slug
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($slug): string
    {
        $model = $this->findModel($slug);
        $modeBlogSettings = BlogSettings::findOne(['type' => BlogSettings::TYPE_MAIN]);

        return $this->render('view', [
            'model' => $model,
            'lastArticles' => $this->getLastArticles(),
            'modeBlogSettings' => $modeBlogSettings ?? new BlogSettings(),
            'text1' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_1] ?? '',
            'text2' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_2] ?? '',
            'text3' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_3] ?? '',
            'text4' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_4] ?? '',
            'text5' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_5] ?? '',
            'text6' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_6] ?? '',
            'text7' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_7] ?? '',
            'text8' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_8] ?? '',
            'text9' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_9] ?? '',
            'text10' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_10] ?? '',
            'text11' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_11] ?? '',
            'text12' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_12] ?? '',
            'text13' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_13] ?? '',
            'text14' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_14] ?? '',
            'text15' => $model->blogArticleContents[BlogArticleContent::TYPE_TEXT_15] ?? '',
            'typeImage1' => $model->blogArticleContents[BlogArticleContent::TYPE_IMAGE_1] ?? '',
            'typeImage2' => $model->blogArticleContents[BlogArticleContent::TYPE_IMAGE_2] ?? '',
            'typeImage3' => $model->blogArticleContents[BlogArticleContent::TYPE_IMAGE_3] ?? '',
            'typeImage4' => $model->blogArticleContents[BlogArticleContent::TYPE_IMAGE_4] ?? '',
            'typeImage5' => $model->blogArticleContents[BlogArticleContent::TYPE_IMAGE_5] ?? '',
        ]);
    }

    /**
     * Finds the BlogArticle model based on its slug value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * 
     * @param string $slug
     * @return BlogArticle the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    private function findModel(string $slug): BlogArticle
    {
        if (($model = BlogArticle::findOne(['slug' => $slug])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function getLastArticles($limit = 2)
    {
        return BlogArticle::find()->limit($limit)->all();
    }
}