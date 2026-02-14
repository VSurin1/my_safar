<?php

namespace backend\controllers;

use backend\models\search\Contacts as ContactsSearch;
use backend\models\search\NewsSearch;
use common\components\SubscriptionCheckBehavior;
use common\models\Colors;
use common\models\Contacts;
use common\models\Faq;
use common\models\MainPageContent;
use common\models\modules\ModuleTranslations;
use common\models\modules\ModuleCurrencies;
use common\models\News;
use common\models\PageInstallmentContent;
use common\models\Page;
use common\models\SeoPages;
use common\models\slider\SliderItem;
use backend\models\search\FaqSearch;
use common\models\AboutUsPageContent;
use common\models\AgentPageContent;
use common\models\modules\ToggleModuleForm;
use common\models\modules\ModulesState;
use common\models\modules\ModuleSettings;
use common\models\Language;
use common\models\FooterContent;
use common\models\HeaderContent;
use common\models\favicon\Favicon;
use common\models\favicon\FaviconItems;
use yii\base\Model;
use yii\web\Controller;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use kartik\form\ActiveForm;
use yii\web\BadRequestHttpException;
use yii\web\Response;

/**
 * AllSettingsController implements the CRUD actions for Order model.
 */
class AllSettingsController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionIndex()
    {
        $modelMainPageContent = MainPageContent::findOne(1) ?? new MainPageContent();
        $modelInstallmentPageContent = PageInstallmentContent::findOne(1) ?? new PageInstallmentContent();
        $modelAboutUsPageContent = AboutUsPageContent::findOne(1) ?? new AboutUsPageContent();
        $modelAgentPageContent = AgentPageContent::findOne(1) ?? new AgentPageContent();
        $modelModules = new ToggleModuleForm();

        return $this->render('index', [
            'modelMainPageContent' => $modelMainPageContent,
            'modelInstallmentPageContent' => $modelInstallmentPageContent,
            'modelAboutUsPageContent' => $modelAboutUsPageContent,
            'modelAgentPageContent' => $modelAgentPageContent,
            'modelModules' => $modelModules,
        ]);
    }

    public function actionMainPageContent($id = 1)
    {
        $model = MainPageContent::findOne($id) ?? new MainPageContent();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post()) && $model->save()) {
            $imageAttributes = [
                'main_banner_image',
                'item1_image_after_slider',
                'item2_image_after_slider',
                'item3_image_after_slider',
                'item4_image_after_slider',
                'item5_image_after_slider',
                'item6_image_after_slider',
                'item7_image_after_slider',
                'video_background_image',
                'item1_image_after_video',
                'item2_image_after_video',
                'item3_image_after_video',
                'six_block_image',
                'seven_block_first_item_image',
                'seven_block_second_item_image',
                'seven_block_third_item_image',
                'eight_block_image',
            ];

            foreach ($imageAttributes as $attribute) {
                $files = UploadedFile::getInstances($model, $attribute);
                if (!empty($files)) {
                    $this->uploadMainPageImage($files, $model, $attribute);
                }
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Ошибка сохранения'];
    }

    public function actionAboutUsPageContent($id = 1)
    {
        $model = AboutUsPageContent::findOne($id) ?? new AboutUsPageContent();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post()) && $model->save()) {
            $imageAttributes = [
                'first_block_first_card_image',
                'first_block_second_card_image',
                'first_block_third_card_image',
                'first_block_four_card_image',
                'first_block_image',
                'second_block_video_background_image',
                'third_block_image',
            ];

            foreach ($imageAttributes as $attribute) {
                $files = UploadedFile::getInstances($model, $attribute);
                if (!empty($files)) {
                    $this->uploadAboutUsImage($files, $model, $attribute);
                }
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Ошибка сохранения'];
    }

    public function actionAgentPageContent($id = 1)
    {
        $model = AgentPageContent::findOne($id) ?? new AgentPageContent();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post()) && $model->save()) {
            $imageAttributes = [
                'first_block_image',
                'second_block_first_card_image',
                'second_block_second_card_image',
                'second_block_third_card_image',
                'third_block_image',
                'four_block_video_background_image',
                'five_block_image',
                'six_block_first_card_image',
                'six_block_second_card_image',
                'six_block_third_card_image',
                'six_block_four_card_image',
                'six_block_image',
            ];

            foreach ($imageAttributes as $attribute) {
                $files = UploadedFile::getInstances($model, $attribute);
                if (!empty($files)) {
                    $this->uploadAgentPageImage($files, $model, $attribute);
                }
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Ошибка сохранения'];
    }

    public function actionInstallmentPageContent($id = 1)
    {
        $model = PageInstallmentContent::findOne($id) ?? new PageInstallmentContent();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post()) && $model->save()) {
            $imageAttributes = [
                'first_block_image',
                'second_block_image',
            ];

            foreach ($imageAttributes as $attribute) {
                $files = UploadedFile::getInstances($model, $attribute);
                if (!empty($files)) {
                    $this->uploadInstallmentPageImage($files, $model, $attribute);
                }
            }
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Ошибка сохранения'];
    }

    public function actionHeaderContent($id = 1)
    {
        $model = HeaderContent::findOne($id) ?? new HeaderContent();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post()) && $model->save()) {
            $imageAttributes = [
                'header_logo',
                'mobile_header_logo',
            ];

            foreach ($imageAttributes as $attribute) {
                $files = UploadedFile::getInstances($model, $attribute);
                if (!empty($files)) {
                    $this->uploadHeaderLogo($files, $model, $attribute);
                }
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Ошибка сохранения'];
    }

    public function actionFooterContent($id = 1)
    {
        $model = FooterContent::findOne($id) ?? new FooterContent();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post()) && $model->save()) {
            $imageAttributes = [
                'footer_logo',
            ];

            foreach ($imageAttributes as $attribute) {
                $files = UploadedFile::getInstances($model, $attribute);
                if (!empty($files)) {
                    $this->uploadFooterLogo($files, $model, $attribute);
                }
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => false, 'message' => 'Ошибка сохранения'];
    }

    public function actionPartnershipAgreement()
    {
        return $this->handleAjaxSaveWithPopupPage(Page::getIdBySlug('partnership-agreement'));
    }

    public function actionOfferta()
    {
        return $this->handleAjaxSaveWithPopupPage(Page::getIdBySlug('offerta'));
    }

    public function actionPrivacyPolicy()
    {
        return $this->handleAjaxSaveWithPopupPage(Page::getIdBySlug('privacy-polucy'));
    }

    public function actionRulesUsingSite()
    {
        return $this->handleAjaxSaveWithPopupPage(Page::getIdBySlug('rules-using-site'));
    }

    public function actionTicketRegistration()
    {
        return $this->handleAjaxSaveWithPopupPage(Page::getIdBySlug('ticket-registration'));
    }

    public function actionPaymentProcedure()
    {
        return $this->handleAjaxSaveWithPopupPage(Page::getIdBySlug('card-payment-procedure'));
    }

    public function actionManageSliders()
    {
        $model = SliderItem::find()->all();

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();

            if ($this->saveSliders($postData, $model)) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Элементы слайдера были успешно сохранены.'];
            } else {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Произошла ошибка в сохранении слайдера.'];
            }
        }

        return $this->renderAjax('manage-sliders', [
            'model' => (empty($model)) ? [new SliderItem] : $model,
        ]);
    }

    private function saveSliders($postData, $model)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $keepIds = array_column($postData['SliderItem'], 'id');
            $existingIds = array_column($model, 'id');

            foreach ($model as $item) {
                if (in_array($item->id, $keepIds)) {
                    $index = array_search($item->id, array_column($postData['SliderItem'], 'id'));
                    $item->attributes = $postData['SliderItem'][$index];
                    $item->imageFile = UploadedFile::getInstance($item, "[$index]img");

                    if ($item->imageFile) {
                        $item->upload();
                    } else {
                        $item->img = $item->getOldAttribute('img');
                    }

                    if (!$item->save()) {
                        throw new \Exception('Failed to save item.');
                    }
                } else {
                    if (!$item->delete()) {
                        throw new \Exception('Failed to delete item.');
                    }
                }
            }

            foreach ($postData['SliderItem'] as $index => $sliderData) {
                if (empty($sliderData['id']) || !in_array($sliderData['id'], $existingIds)) {
                    $newSlider = new SliderItem();
                    $newSlider->attributes = $sliderData;
                    $newSlider->imageFile = UploadedFile::getInstance($newSlider, "[$index]img");

                    if ($newSlider->imageFile) {
                        $newSlider->upload();
                    }

                    if (!$newSlider->save()) {
                        throw new \Exception('Failed to save new item.');
                    }
                }
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    public function actionFaqContent()
    {
        $searchModel = new FaqSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->renderAjax('faq/_faq_content', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreateFaq()
    {
        $model = new Faq();
        $type = Yii::$app->request->get('type');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if (Yii::$app->request->isAjax) {
                return $this->actionFaqContent();
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('faq/_faq_form', ['model' => $model, 'type' => $type]);
        }
    }

    public function actionUpdateFaq($id)
    {
        $model = $this->findFaqModel($id);
        $type = $model->type;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if (Yii::$app->request->isAjax) {
                return $this->actionFaqContent();
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('faq/_faq_form', ['model' => $model, 'type' => $type]);
        }
    }

    public function actionDeleteFaq($id)
    {
        $model = $this->findFaqModel($id);
        $model->delete();

        if (Yii::$app->request->isAjax) {
            return $this->actionFaqContent();
        }
    }

    public function actionContactsContent()
    {
        $searchModel = new ContactsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->renderAjax('contacts/_contacts_content', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionContactsCreate()
    {
        $model = new Contacts();

        if ($model->load(Yii::$app->request->post()) && $model->save() && $model->upload()) {
            if (Yii::$app->request->isAjax) {
                return $this->actionContactsContent();
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('contacts/_contacts_form', ['model' => $model]);
        }
    }

    public function actionContactsUpdate($id)
    {
        $model = $this->findContactsModel($id);

        if (Yii::$app->request->isPost && empty(Yii::$app->request->post('Contacts')['active_icon'])) {
            $model->active_icon = 0;
        }

        if ($model->load(Yii::$app->request->post()) && $model->save() && $model->upload()) {
            if (Yii::$app->request->isAjax) {
                return $this->actionContactsContent();
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('contacts/_contacts_form', ['model' => $model]);
        }
    }

    public function actionContactsDelete($id)
    {
        $this->findContactsModel($id)->delete();

        if (Yii::$app->request->isAjax) {
            return $this->actionContactsContent();
        }
    }

    public function actionNewsContent()
    {
        $searchModel = new NewsSearch();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->renderAjax('news/_news_content', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionNewsCreate()
    {
        $model = new News();
        $type = Yii::$app->request->get('type');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'image');
            $this->uploadNewsImage($images, $model, 'image');

            if (Yii::$app->request->isAjax) {
                return $this->actionNewsContent();
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('news/_news_form', ['model' => $model, 'type' => $type]);
        }
    }


    public function actionNewsUpdate($id)
    {
        $model = $this->findNewsModel($id);
        $type = $model->type;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $images = UploadedFile::getInstances($model, 'image');
            $this->uploadNewsImage($images, $model, 'image');

            if (Yii::$app->request->isAjax) {
                return $this->actionNewsContent();
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('news/_news_form', ['model' => $model, 'type' => $type]);
        }
    }

    public function actionNewsDelete($id)
    {
        $model = $this->findNewsModel($id);
        $model->delete();

        if (Yii::$app->request->isAjax) {
            return $this->actionNewsContent();
        }
    }

    public function actionSeoContent()
    {
        return $this->renderAjax('seo/seo-index');
    }

    public function actionEditSeoContent($page)
    {
        $model = SeoPages::findOne(['page' => $page]);
        if (!$model) {
            $model = new SeoPages();
            $model->page = $page;
        }

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Данные успешно сохранены');
                return ['success' => true, 'message' => Yii::$app->session->getFlash('success')];
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при сохранении данных');
                return ['success' => false, 'message' => Yii::$app->session->getFlash('error')];
            }
        }

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('seo/seo-form', [
                'model' => $model,
            ]);
        }
    }

    public function actionApiContent()
    {
        return $this->renderAjax('api/api-index');
    }

    public function actionEditFaviconPage()
    {
        $model = Favicon::find()->one();
        if (!$model) {
            $model = new Favicon();
        }

        $modelFaviconItems = FaviconItems::find()->all();

        if (Yii::$app->request->isAjax && Yii::$app->request->isPost) {

            $postData = Yii::$app->request->post();

            if ($this->saveFaviconItems($postData, $modelFaviconItems) && $model->save()) {
                $imageAttributes = [
                    'favicon_img',
                ];

                foreach ($imageAttributes as $attribute) {
                    $files = UploadedFile::getInstances($model, $attribute);
                    if (!empty($files)) {
                        $this->uploadFavicon($files, $model, $attribute);
                    }
                }

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Данные были успешно сохранены.'];
            } else {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Ошибка сохранения.'];
            }
        }

        return $this->renderAjax('favicon/favicon-index', [
            'model' => $model,
            'modelFaviconItems' => (empty($modelFaviconItems)) ? [new FaviconItems] : $modelFaviconItems,
        ]);
    }

    private function saveFaviconItems($postData, &$modelFaviconItems)
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $keepIds = array_column($postData['FaviconItems'], 'id');
            $existingIds = array_column($modelFaviconItems, 'id');

            foreach ($modelFaviconItems as $item) {
                if (in_array($item->id, $keepIds)) {
                    $index = array_search($item->id, array_column($postData['FaviconItems'], 'id'));
                    $item->attributes = $postData['FaviconItems'][$index];
                    $item->faviconImg = UploadedFile::getInstance($item, "[$index]favicon");

                    if ($item->faviconImg) {
                        $item->upload();
                    } else {
                        $item->favicon = $item->getOldAttribute('favicon');
                    }

                    if (!$item->save()) {
                        throw new \Exception('Failed to save item.');
                    }
                } else {
                    if (!$item->delete()) {
                        throw new \Exception('Failed to delete item.');
                    }
                }
            }

            foreach ($postData['FaviconItems'] as $index => $faviconData) {
                if (empty($faviconData['id']) || !in_array($faviconData['id'], $existingIds)) {
                    $newFavicon = new FaviconItems();
                    $newFavicon->attributes = $faviconData;
                    $newFavicon->faviconImg = UploadedFile::getInstance($newFavicon, "[$index]favicon");

                    if ($newFavicon->faviconImg) {
                        $newFavicon->upload();
                    }

                    if (!$newFavicon->save()) {
                        throw new \Exception('Failed to save new item.');
                    }
                }
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    public function actionStylesContent()
    {
        $model = Colors::find()->one();
        if (!$model) {
            $model = new Colors();
            $model->background_first_highlighted_color = $model->hexToRgb($model->first_highlighted_color);
        }

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $model->background_first_highlighted_color = $model->hexToRgb($model->first_highlighted_color);
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Данные успешно сохранены');
                return ['success' => true, 'message' => Yii::$app->session->getFlash('success')];
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при сохранении данных');
                return ['success' => false, 'message' => Yii::$app->session->getFlash('error')];
            }
        }

        return $this->renderAjax('styles/styles-index', [
            'model' => $model
        ]);
    }

    public function actionToggleModule($moduleId)
    {
        $model = new ToggleModuleForm();

        if (Yii::$app->request->isAjax) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                ModulesState::setState($moduleId, $model->options);

                $viewsWithSettings = [
                    1 => 'modules/_module-installment',
                    2 => 'modules/_module-translations',
                    3 => 'modules/_module-newsletter',
                    4 => 'modules/_module-currency',
                    5 => 'modules/_module-call-button',
                    6 => 'modules/_module-online-payment',
                    10 => 'modules/_module-weather'
                ];

                $viewsWithoutSettings = [
                    7 => 'modules/_module-additional-services',
                    8 => 'modules/_module-blog',
                    9 => 'modules/_module-bonus'
                ];

                if (array_key_exists($moduleId, $viewsWithSettings)) {
                    $existingSettings = ModuleSettings::findAll(['module_id' => $moduleId]);
                    $existingSettingsAssoc = [];

                    foreach ($existingSettings as $setting) {
                        $existingSettingsAssoc[$setting->key] = $setting;
                    }

                    return $this->renderAjax($viewsWithSettings[$moduleId], [
                        'model' => $model,
                        'moduleId' => $moduleId,
                        'existingSettings' => $existingSettingsAssoc,
                    ]);
                } elseif (array_key_exists($moduleId, $viewsWithoutSettings)) {
                    return $this->renderAjax($viewsWithoutSettings[$moduleId], [
                        'model' => $model,
                        'moduleId' => $moduleId,
                    ]);
                }

            }
        } else {
            return $this->redirect('/all-settings');
        }
    }

    public function actionModuleInstallment()
    {
        $modelModules = new ToggleModuleForm();
        $existingSettings = ModuleSettings::findAll(['module_id' => 1]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

         return $this->renderAjax('modules/_module-installment', [
            'model' => $modelModules,
            'moduleId' => 1,
            'existingSettings' => $existingSettingsAssoc,
        ]);
    }

    public function actionModuleTranslation()
    {
        $modelModules = new ToggleModuleForm();
        $modelLanguages = Language::find()->indexBy('lang')->all();
        $existingSettings = ModuleSettings::findAll(['module_id' => 2]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

        return $this->renderAjax('modules/_module-translations', [
            'model' => $modelModules,
            'moduleId' => 2,
            'existingSettings' => $existingSettingsAssoc,
            'modelLanguages' => $modelLanguages,
        ]);
    }

    public function actionModuleNewsLetter()
    {
        $modelModules = new ToggleModuleForm();
        $existingSettings = ModuleSettings::findAll(['module_id' => 3]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

        return $this->renderAjax('modules/_module-newsletter', [
            'model' => $modelModules,
            'moduleId' => 3,
            'existingSettings' => $existingSettingsAssoc,
        ]);
    }

    public function actionModuleCurrency()
    {
        $modelModules = new ToggleModuleForm();
        $existingSettings = ModuleSettings::findAll(['module_id' => 4]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

        return $this->renderAjax('modules/_module-currency', [
            'model' => $modelModules,
            'moduleId' => 4,
            'existingSettings' => $existingSettingsAssoc,
        ]);
    }

    public function actionModuleSocialButtons()
    {
        $modelModules = new ToggleModuleForm();
        $existingSettings = ModuleSettings::findAll(['module_id' => 5]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

        return $this->renderAjax('modules/_module-call-button', [
            'model' => $modelModules,
            'moduleId' => 5,
            'existingSettings' => $existingSettingsAssoc,
        ]);
    }

    public function actionModuleOnlinePayment()
    {
        $modelModules = new ToggleModuleForm();
        $existingSettings = ModuleSettings::findAll(['module_id' => 6]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

        return $this->renderAjax('modules/_module-online-payment', [
            'model' => $modelModules,
            'moduleId' => 6,
            'existingSettings' => $existingSettingsAssoc,
        ]);
    }

    public function actionModuleAdditionalServices()
    {
        $modelModules = new ToggleModuleForm();

        return $this->renderAjax('modules/_module-additional-services', [
            'model' => $modelModules,
            'moduleId' => 7,
        ]);
    }

    public function actionModuleBlog()
    {
        $modelModules = new ToggleModuleForm();

        return $this->renderAjax('modules/_module-blog', [
            'model' => $modelModules,
            'moduleId' => 8,
        ]);
    }

    public function actionModuleBonus()
    {
        $modelModules = new ToggleModuleForm();

        return $this->renderAjax('modules/_module-bonus', [
            'model' => $modelModules,
            'moduleId' => 9,
        ]);
    }

    public function actionModuleWeather()
    {
        $modelModules = new ToggleModuleForm();
        $existingSettings = ModuleSettings::findAll(['module_id' => 10]);

        $existingSettingsAssoc = [];
        foreach ($existingSettings as $setting) {
            $existingSettingsAssoc[$setting->key] = $setting;
        }

        return $this->renderAjax('modules/_module-weather', [
            'model' => $modelModules,
            'moduleId' => 10,
            'existingSettings' => $existingSettingsAssoc,
        ]);
    }

    public function actionSaveModuleSettings($moduleId, $moduleState)
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $postData = Yii::$app->request->post('ModuleSettings');

            foreach ($postData as $key => $value) {
                $setting = ModuleSettings::findOne(['key' => $key, 'module_id' => $moduleId]);
                if ($setting) {
                    $setting->value = $value;
                } else {
                    $setting = new ModuleSettings([
                        'module_id' => $moduleId,
                        'key' => $key,
                        'value' => $value,
                    ]);
                }
                if (!$setting->save()) {
                    return ['success' => false, 'message' => 'Ошибка сохранения данных'];
                }
            }

            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }

        throw new BadRequestHttpException('Invalid request');
    }

    public function actionSaveModuleTranslations()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $postData = Yii::$app->request->post('ModuleTranslations', []);
            foreach ($postData as $lang => $data) {
                $enabled = isset($data['enable']) ? $data['enable'] : 0;
                $languageSetting = ModuleTranslations::findOne(['lang' => $lang]) ?? new ModuleTranslations(['lang' => $lang]);
                $languageSetting->enable = (int)$enabled;
                if (!$languageSetting->save()) {
                    $success = false;
                }
            }

            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }
    }

    public function actionSaveModuleCurrencies()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $postData = Yii::$app->request->post('ModuleCurrencies', []);
            foreach ($postData as $currency => $data) {
                $enabled = isset($data['enable']) ? (int)$data['enable'] : 0;
                $currencySetting = ModuleCurrencies::findOne(['currency' => $currency]) ?? new ModuleCurrencies(['currency' => $currency]);
                $currencySetting->enable = $enabled;
                $currencySetting->save();
            }

            return ['success' => true, 'message' => 'Данные успешно сохранены'];
        }
    }

    private function uploadMainPageImage($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/main-page/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $images[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadInstallmentPageImage($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/installment-page-content/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $images[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadPagePdf($pdf, $model, $attribute)
    {
        if (!empty($pdf)) {
            $path = '../../frontend/web/uploads/page/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $pdf[0];
            $fileName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $fileName);
            $model->$attribute = $fileName;
            $model->save();
        }
    }

    private function uploadNewsImage($images, $model, $attribute)
    {
        if (!empty($images)) {
            $path = '../../frontend/web/uploads/news/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $images[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadAboutUsImage($files, $model, $attribute)
    {
        if (!empty($files)) {
            $path = '../../frontend/web/uploads/about-us/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $files[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadAgentPageImage($files, $model, $attribute)
    {
        if (!empty($files)) {
            $path = '../../frontend/web/uploads/agent-page/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $files[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadHeaderLogo($files, $model, $attribute)
    {
        if (!empty($files)) {
            $path = '../../frontend/web/uploads/header/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $files[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadFooterLogo($files, $model, $attribute)
    {
        if (!empty($files)) {
            $path = '../../frontend/web/uploads/footer/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $files[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    private function uploadFavicon($files, $model, $attribute)
    {
        if (!empty($files)) {
            $path = '../../frontend/web/uploads/favicon/' . $model->id . '/';
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $image = $files[0];
            $imageName = $image->baseName . '__' . md5($image->baseName) . '__' . time() . '.' . $image->extension;
            $image->saveAs($path . $imageName);
            $model->$attribute = $imageName;
            $model->save();
        }
    }

    /**
     * Loads content based on the type provided.
     *
     * @param string $type The type of content to load.
     * @return string The rendered content.
     * @throws \yii\web\NotFoundHttpException if the page type is not found.
     */
    public function actionLoadContent($type)
    {
        $contentMap = [
            'home' => [
                'modelClass' => MainPageContent::class,
                'view' => 'main-page-content',
                'id' => 1
            ],
            'about-us' => [
                'modelClass' => AboutUsPageContent::class,
                'view' => 'about-us-page-content',
                'id' => 1
            ],
            'agent' => [
                'modelClass' => AgentPageContent::class,
                'view' => 'agent-page-content',
                'id' => 1
            ],
            'installment' => [
                'modelClass' => PageInstallmentContent::class,
                'view' => 'installment-page-content',
                'id' => 1
            ],
            'offerta' => [
                'modelClass' => Page::class,
                'view' => 'offerta',
                'id' => Page::getIdBySlug('offerta')
            ],
            'privacy-policy' => [
                'modelClass' => Page::class,
                'view' => 'privacy-policy',
                'id' => Page::getIdBySlug('privacy-polucy')
            ],
            'rules-using-site' => [
                'modelClass' => Page::class,
                'view' => 'rules-using-site',
                'id' => Page::getIdBySlug('rules-using-site')
            ],
            'partnership-agreement' => [
                'modelClass' => Page::class,
                'view' => 'partnership-agreement',
                'id' => Page::getIdBySlug('partnership-agreement')
            ],
            'ticket-registration' => [
                'modelClass' => Page::class,
                'view' => 'ticket-registration',
                'id' => Page::getIdBySlug('ticket-registration')
            ],
            'payment-procedure' => [
                'modelClass' => Page::class,
                'view' => 'card-payment-procedure',
                'id' => Page::getIdBySlug('card-payment-procedure')
            ],
            'header' => [
                'modelClass' => HeaderContent::class,
                'view' => 'header-page-content',
                'id' => 1
            ],
            'footer' => [
                'modelClass' => FooterContent::class,
                'view' => 'footer-page-content',
                'id' => 1
            ],
        ];

        if (!isset($contentMap[$type])) {
            throw new \yii\web\NotFoundHttpException('Страница не найдена.');
        }

        $config = $contentMap[$type];
        $model = $this->findModel($config['modelClass'], $config['id']);

        return $this->renderAjax($config['view'], ['model' => $model]);
    }

    /**
     * Handles the Ajax request for saving page content.
     *
     * @param int $id The ID of the page.
     * @return array The response indicating success or failure.
     */
    protected function handleAjaxSaveWithPopupPage($id)
    {
        $model = Page::findOne($id) ?? new Page();

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = yii\web\Response::FORMAT_JSON;

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $fileAttributes = [
                    'pdf_content',
                ];

                foreach ($fileAttributes as $attribute) {
                    $files = UploadedFile::getInstances($model, $attribute);
                    if (!empty($files)) {
                        $this->uploadPagePdf($files, $model, $attribute);
                    }
                }

                return ['success' => true, 'message' => 'Данные успешно сохранены'];
            }

            return ['success' => false, 'message' => 'Ошибка сохранения'];
        }
    }

    /**
     * Finds a model by class name and ID, or returns a new instance if not found.
     *
     * @param string $modelClass The model class name.
     * @param int $id The ID of the model.
     * @return \yii\db\ActiveRecord The model instance.
     */
    protected function findModel($modelClass, $id)
    {
        return $modelClass::findOne($id) ?? new $modelClass;
    }

    /**
     * Finds the Faq model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Faq the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findFaqModel($id)
    {
        if (($model = Faq::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the Contacts model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Contacts the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findContactsModel($id)
    {
        if (($model = Contacts::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finds the News model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return News the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findNewsModel($id)
    {
        if (($model = News::findOne($id)) !== null) {
            return $model;
        }
    }
}
