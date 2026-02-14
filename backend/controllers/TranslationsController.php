<?php

namespace backend\controllers;

use common\components\SubscriptionCheckBehavior;
use Yii;
use common\models\translate\Translations;
use common\models\translate\search\TranslateSearch;
use common\models\Language;
use common\models\modules\ModuleSettings;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ArrayDataProvider;

/**
 * TranslationsController implements the CRUD actions for Translations model.
 */
class TranslationsController extends Controller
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
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    /**
     * Lists all Translations models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TranslateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $languages = Language::find()->all();
        $languageList = [];
        foreach ($languages as $language) {
            $languageList[$language->id] = $language->title;
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'languageList' => $languageList,
        ]);
    }

    /**
     * Updates an existing Translations model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $translations = $model::find()->where([
            'object_id' => $model->object_id,
            'table' => $model->table,
            'column' => $model->column,
        ])->all();

        $translationDataProvider = new ArrayDataProvider([
            'allModels' => $translations,
            'pagination' => [
                'pageSize' => 10000,
            ],
        ]);

        if ($model->load(Yii::$app->request->post())) {
            if ($model->lang->code === 'ru') {
                throw new NotFoundHttpException('Оригинал не переводится');
            }

            if ($model->save()) {
                return $this->redirect(['update', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'translationDataProvider' => $translationDataProvider,
        ]);
    }

    public function actionAddTranslate($id, $isRedirect = true)
    {
        $model = $this->findModel($id);
        $languages = Language::find()->where(['not', ['code' => 'ru']])->all();

        foreach ($languages as $language) {
            $modelData = [
                'lang_id' => $language->id,
                'object_id' => $model->object_id,
                'table' => $model->table,
                'column' => $model->column,
            ];

            $hasTranslate = Translations::find()->where($modelData)->exists();


            if (!$hasTranslate) {
                $modelData['value'] = '&nbsp;';
                $modelTranslate = new Translations($modelData);
                $modelTranslate->save();
            }
        }

        if ($isRedirect) {
            return $this->redirect(['update', 'id' => $model->id]);
        }
    }

    public function actionAllTranslate($id)
    {
        // Добавляем все языки на которых еще нет перевода
        $this->actionAddTranslate($id, false);

        // Переводим все значения
        $model = $this->findModel($id);
        $modelLang = Language::find()->where(['code' => 'ru'])->one();
        $modelOrigin = Translations::find()->where([
            'lang_id' => $modelLang,
            'object_id' => $model->object_id,
            'table' => $model->table,
            'column' => $model->column,
        ])->one();

        $languages = Language::find()->where(['not', ['code' => 'ru']])->all();

        foreach ($languages as $language) {
            $modelData = [
                'lang_id' => $language->id,
                'object_id' => $model->object_id,
                'table' => $model->table,
                'column' => $model->column,
            ];

            $modelTranslate = Translations::find()->where($modelData)->one();
            if ($modelTranslate->lang->code === 'ru') {
                throw new NotFoundHttpException('Оригинал не переводится');
            }

            if ($modelTranslate) {
                $modelTranslate->value = $this->translateChatGpt($modelTranslate, $modelOrigin->value);
                $modelTranslate->save();
            }
        }

        return $this->redirect(['update', 'id' => $model->id]);
    }

    public function actionDuplicate($id)
    {
        // Добавляем все языки на которых еще нет перевода
        $this->actionAddTranslate($id, false);

        // Переводим все значения
        $model = $this->findModel($id);
        $modelLang = Language::find()->where(['code' => 'ru'])->one();
        $modelOrigin = Translations::find()->where([
            'lang_id' => $modelLang,
            'object_id' => $model->object_id,
            'table' => $model->table,
            'column' => $model->column,
        ])->one();

        $languages = Language::find()->where(['not', ['code' => 'ru']])->all();

        foreach ($languages as $language) {
            $modelData = [
                'lang_id' => $language->id,
                'object_id' => $model->object_id,
                'table' => $model->table,
                'column' => $model->column,
            ];

            $modelTranslate = Translations::find()->where($modelData)->one();
            if ($modelTranslate->lang->code === 'ru') {
                throw new NotFoundHttpException('Оригинал не переводится');
            }

            if ($modelTranslate) {
                $modelTranslate->value = $modelOrigin->value;
                $modelTranslate->save();
            }
        }

        return $this->redirect(['update', 'id' => $model->id]);
    }

    public function actionTranslate($id)
    {
        $model = $this->findModel($id);
        $modelLang = Language::find()->where(['code' => 'ru'])->one();
        $modelOrigin = Translations::find()->where([
            'lang_id' => $modelLang,
            'object_id' => $model->object_id,
            'table' => $model->table,
            'column' => $model->column,
        ])->one();

        if (!$modelOrigin) {
            throw new NotFoundHttpException('Нету оригинального значение в БД');
        } elseif ($model->lang->code === 'ru') {
            throw new NotFoundHttpException('Оригинал не переводится');
        }

        $model->value = $this->translateChatGpt($model, $modelOrigin->value);
        $model->save();

        return $this->redirect(['update', 'id' => $model->id]);
    }

    private function translateChatGpt($model, $value)
    {
        $keysForModuleTranslations = ['gpt'];
        $valuesForModuleTranslations = ModuleSettings::getValuesByKeys(2, $keysForModuleTranslations);

        $prompt = sprintf(getenv('TRANSLATE_OPENAI_PROMPT'), $model->lang->title);
        $prompt .= $value;

        $data = array(
            "model" => getenv('TRANSLATE_OPENAI_MODEL') ?? 'gpt-3.5-turbo-0125',
            "messages" => array(
                array(
                    "role" => getenv('TRANSLATE_OPENAI_ROLE') ?? 'system',
                    "content" => $prompt
                )
            ),
        );

        $data_string = json_encode($data);

        $link = getenv('TRANSLATE_OPENAI_LINK') ?? 'https://api.openai.com/v1/chat/completions';
        $ch = curl_init($link);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $valuesForModuleTranslations['gpt'],
                'Content-Length: ' . strlen($data_string))
        );

        $result = curl_exec($ch);
        curl_close($ch);

        $resultJson = json_decode($result, true);

        return $resultJson['choices'][0]['message']['content'];
    }

    /**
     * Finds the Translations model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Translations the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Translations::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
