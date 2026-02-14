<?php

namespace backend\controllers;


use common\models\slider\SliderItem;
use common\models\DynamicFormModel;
use Exception;
use common\models\RBAC;
use kartik\depdrop\DepDropAction;
use Throwable;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\db\ActiveRecord;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\BaseFileHelper;


/**
 * SliderController implements the CRUD actions for Slider model.
 */
class SliderController extends Controller
{
    public function actionManageSliders()
    {
        $model = SliderItem::find()->all();

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            
            if ($this->saveSliders($postData, $model)) {
                Yii::$app->session->setFlash('success', 'Sliders saved successfully');
                return $this->refresh();
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save sliders');
            }
        }

        return $this->render('manage-sliders', [
            'model' => (empty($model)) ? [new SliderItem] : $model,
        ]);
    }

    private function saveSliders($postData, $model)
    {
        $transaction = Yii::$app->db->beginTransaction();
        Model::loadMultiple($model, $postData);

        try {
            foreach ($model as $key => $item) {
                // Check if the slider is included in the submitted data
                if (isset($postData['SliderItem'][$key])) {
                    $item->attributes = $postData['SliderItem'][$key];

                    // Check if a new image file is uploaded for this element
                    $item->imageFile = UploadedFile::getInstance($item, "[$key]img");
                    if ($item->imageFile) {
                        $item->upload();
                    } else {
                        // If no new image is uploaded, use the old image file path
                        $item->img = $item->getOldAttribute('img');
                    }

                    // Check if the item already exists in the database
                    $existingItem = SliderItem::findOne($item->id);

                    if ($existingItem) {
                        // Update the existing item's attributes
                        $existingItem->attributes = $item->attributes;
                        $existingItem->save();
                    }
                } else {
                    // If not included in the submitted data, delete the slider
                    $item->delete();
                }
            }

            // Handle new sliders
            if (isset($postData['SliderItem'])) {
                foreach ($postData['SliderItem'] as $key => $sliderData) {
                    // Check if the item does not already exist
                    $existingItem = SliderItem::findOne(['id' => $sliderData['id']]);
                    if (!$existingItem) {
                        $newSlider = new SliderItem();
                        $newSlider->attributes = $sliderData;

                        // Check if a new image file is uploaded for this element
                        $newSlider->imageFile = UploadedFile::getInstance($newSlider, "[$key]img");
                        if ($newSlider->imageFile) {
                            $newSlider->upload();
                        }

                        $newSlider->save();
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
}