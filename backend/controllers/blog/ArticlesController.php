<?php

namespace backend\controllers\blog;

use common\components\SubscriptionCheckBehavior;
use common\models\blog\BlogArticleCategory;
use common\models\blog\BlogArticleContent;
use common\models\blog\BlogArticleTag;
use common\models\RBAC;
use Yii;
use common\models\blog\BlogArticle;
use backend\models\search\blog\BlogArticleSearch;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\helpers\Inflector;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ArticleController implements the CRUD actions for BlogArticle model.
 */
class ArticlesController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_MANAGE_MAXIMUM_SUBSCRIPTION, RBAC::PERMISSION_BACKEND_MANAGE_UNIQUE_SUBSCRIPTION]
                    ]
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * Lists all BlogArticle models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BlogArticleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single BlogArticle model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new BlogArticle model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new BlogArticle();
        $model->scenario = 'create';

        $typeText1 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_1);
        $typeText2 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_2);
        $typeText3 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_3);
        $typeText4 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_4);
        $typeText5 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_5);
        $typeText6 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_6);
        $typeText7 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_7);
        $typeText8 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_8);
        $typeText9 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_9);
        $typeText10 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_10);
        $typeText11 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_11);
        $typeText12 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_12);
        $typeText13 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_13);
        $typeText14 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_14);
        $typeText15 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_15);
        $typeImage1 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_1);
        $typeImage2 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_2);
        $typeImage3 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_3);
        $typeImage4 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_4);
        $typeImage5 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_5);

        if (
            $model->load(Yii::$app->request->post()) && $model->save()
            && $typeText1->create($typeText1, $model->id, 'typeText1')
            && $typeText1->create($typeText2, $model->id, 'typeText2')
            && $typeText1->create($typeText3, $model->id, 'typeText3')
            && $typeText1->create($typeText4, $model->id, 'typeText4')
            && $typeText1->create($typeText5, $model->id, 'typeText5')
            && $typeText1->create($typeText6, $model->id, 'typeText6')
            && $typeText1->create($typeText7, $model->id, 'typeText7')
            && $typeText1->create($typeText8, $model->id, 'typeText8')
            && $typeText1->create($typeText9, $model->id, 'typeText9')
            && $typeText1->create($typeText10, $model->id, 'typeText10')
            && $typeText1->create($typeText11, $model->id, 'typeText11')
            && $typeText1->create($typeText12, $model->id, 'typeText12')
            && $typeText1->create($typeText13, $model->id, 'typeText13')
            && $typeText1->create($typeText14, $model->id, 'typeText14')
            && $typeText1->create($typeText15, $model->id, 'typeText15')
            && $typeImage1->create($typeImage1, $model->id, 'typeImage1', true)
            && $typeImage2->create($typeImage2, $model->id, 'typeImage2', true)
            && $typeImage3->create($typeImage3, $model->id, 'typeImage3', true)
            && $typeImage4->create($typeImage4, $model->id, 'typeImage4', true)
            && $typeImage5->create($typeImage5, $model->id, 'typeImage5', true)
        ) {
            $modelArticleCategoryIds = Yii::$app->request->post('BlogArticleCategory')['category_id'];
            foreach ($modelArticleCategoryIds as $categoryId) {
                (new BlogArticleCategory(['article_id' => $model->id, 'category_id' => $categoryId]))->save();
            }

            $modelArticleTagIds = Yii::$app->request->post('BlogArticleTag')['tag_id'];
            foreach ($modelArticleTagIds as $tagId) {
                (new BlogArticleTag(['article_id' => $model->id, 'tag_id' => $tagId]))->save();
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'modelArticleCategory' => [new BlogArticleCategory()],
            'modelArticleTag' => [new BlogArticleTag()],
            'typeText1' => $typeText1,
            'typeText2' => $typeText2,
            'typeText3' => $typeText3,
            'typeText4' => $typeText4,
            'typeText5' => $typeText5,
            'typeText6' => $typeText6,
            'typeText7' => $typeText7,
            'typeText8' => $typeText8,
            'typeText9' => $typeText9,
            'typeText10' => $typeText10,
            'typeText11' => $typeText11,
            'typeText12' => $typeText12,
            'typeText13' => $typeText13,
            'typeText14' => $typeText14,
            'typeText15' => $typeText15,
            'typeImage1' => $typeImage1,
            'typeImage2' => $typeImage2,
            'typeImage3' => $typeImage3,
            'typeImage4' => $typeImage4,
            'typeImage5' => $typeImage5,
        ]);
    }

    /**
     * Updates an existing BlogArticle model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelArticleCategory = $model->articleCategory;
        $modelArticleTag = $model->articleTag;
        $typeText1 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_1);
        $typeText2 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_2);
        $typeText3 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_3);
        $typeText4 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_4);
        $typeText5 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_5);
        $typeText6 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_6);
        $typeText7 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_7);
        $typeText8 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_8);
        $typeText9 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_9);
        $typeText10 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_10);
        $typeText11 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_11);
        $typeText12 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_12);
        $typeText13 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_13);
        $typeText14 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_14);
        $typeText15 = $model->getBlogArticleContent(BlogArticleContent::TYPE_TEXT_15);
        $typeImage1 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_1);
        $typeImage2 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_2);
        $typeImage3 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_3);
        $typeImage4 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_4);
        $typeImage5 = $model->getBlogArticleContent(BlogArticleContent::TYPE_IMAGE_5);

        if ($model->load(Yii::$app->request->post())) {
            $modelArticleCategoryIds = Yii::$app->request->post('BlogArticleCategory')['category_id'];
            BlogArticleCategory::deleteAll(['article_id' => $model->id]);
            foreach ($modelArticleCategoryIds as $categoryId) {
                (new BlogArticleCategory(['article_id' => $model->id, 'category_id' => $categoryId]))->save();
            }

            $modelArticleTagIds = Yii::$app->request->post('BlogArticleTag')['tag_id'];
            BlogArticleTag::deleteAll(['article_id' => $model->id]);
            foreach ($modelArticleTagIds as $tagId) {
                (new BlogArticleTag(['article_id' => $model->id, 'tag_id' => $tagId]))->save();
            }
        }

        if (
            $model->load(Yii::$app->request->post()) && $model->save()
            && $typeText1->load(Yii::$app->request->post(), 'typeText1') && $typeText1->save()
            && $typeText2->load(Yii::$app->request->post(), 'typeText2') && $typeText2->save()
            && $typeText3->load(Yii::$app->request->post(), 'typeText3') && $typeText3->save()
            && $typeText4->load(Yii::$app->request->post(), 'typeText4') && $typeText4->save()
            && $typeText5->load(Yii::$app->request->post(), 'typeText5') && $typeText5->save()
            && $typeText6->load(Yii::$app->request->post(), 'typeText6') && $typeText6->save()
            && $typeText7->load(Yii::$app->request->post(), 'typeText7') && $typeText7->save()
            && $typeText8->load(Yii::$app->request->post(), 'typeText8') && $typeText8->save()
            && $typeText9->load(Yii::$app->request->post(), 'typeText9') && $typeText9->save()
            && $typeText10->load(Yii::$app->request->post(), 'typeText10') && $typeText10->save()
            && $typeText11->load(Yii::$app->request->post(), 'typeText11') && $typeText11->save()
            && $typeText12->load(Yii::$app->request->post(), 'typeText12') && $typeText12->save()
            && $typeText13->load(Yii::$app->request->post(), 'typeText13') && $typeText13->save()
            && $typeText14->load(Yii::$app->request->post(), 'typeText14') && $typeText14->save()
            && $typeText15->load(Yii::$app->request->post(), 'typeText15') && $typeText15->save()
            && $typeImage1->load(Yii::$app->request->post(), 'typeImage1') && $typeImage1->upload('typeImage1')->save()
            && $typeImage2->load(Yii::$app->request->post(), 'typeImage2') && $typeImage2->upload('typeImage2')->save()
            && $typeImage3->load(Yii::$app->request->post(), 'typeImage3') && $typeImage3->upload('typeImage3')->save()
            && $typeImage4->load(Yii::$app->request->post(), 'typeImage4') && $typeImage4->upload('typeImage4')->save()
            && $typeImage5->load(Yii::$app->request->post(), 'typeImage5') && $typeImage5->upload('typeImage5')->save()
        ) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'modelArticleCategory' => empty($modelArticleCategory) ? [new BlogArticleCategory()] : $modelArticleCategory,
            'modelArticleTag' => empty($modelArticleTag) ? [new BlogArticleTag()] : $modelArticleTag,
            'typeText1' => $typeText1,
            'typeText2' => $typeText2,
            'typeText3' => $typeText3,
            'typeText4' => $typeText4,
            'typeText5' => $typeText5,
            'typeText6' => $typeText6,
            'typeText7' => $typeText7,
            'typeText8' => $typeText8,
            'typeText9' => $typeText9,
            'typeText10' => $typeText10,
            'typeText11' => $typeText11,
            'typeText12' => $typeText12,
            'typeText13' => $typeText13,
            'typeText14' => $typeText14,
            'typeText15' => $typeText15,
            'typeImage1' => $typeImage1,
            'typeImage2' => $typeImage2,
            'typeImage3' => $typeImage3,
            'typeImage4' => $typeImage4,
            'typeImage5' => $typeImage5,
        ]);
    }

    /**
     * Deletes an existing BlogArticle model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the BlogArticle model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return BlogArticle the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = BlogArticle::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
