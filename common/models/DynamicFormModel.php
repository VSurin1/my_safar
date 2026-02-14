<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\db\Exception;

class DynamicFormModel extends Model
{
    /**
     * Creates and populates a set of models.
     *
     * @param string  $modelClass
     * @param array   $multipleModels
     * @param  string $pk
     * @return array
     */
    public static function createMultiple($modelClass, $multipleModels = [], $pk = 'id')
    {
        $model    = new $modelClass;
        $formName = $model->formName();
        $post     = Yii::$app->request->post($formName);
        $models   = [];

        if (!empty($multipleModels)) {
            $keys           = array_keys(ArrayHelper::map($multipleModels, $pk, $pk));
            $multipleModels = array_combine($keys, $multipleModels);
        }

        if ($post && is_array($post)) {
            foreach ($post as $i => $item) {
                if (isset($item[$pk]) && !empty($item[$pk]) && isset($multipleModels[$item[$pk]])) {
                    $models[] = $multipleModels[$item[$pk]];
                } else {
                    $models[] = new $modelClass;
                }
            }
        }

        unset($model, $formName, $post);

        return $models;
    }

    /**
     * Creates and populates a set of models with index.
     *
     * @param string $modelClass
     * @param array $data
     * @param string $indexAttribute
     * @return array
     */
    public static function createMultipleWithIndex($modelClass, $indexAttribute, $data = [])
    {
        $formName = (new $modelClass())->formName();
        $post     = Yii::$app->request->post($formName);
        $models   = [];
        $modelsById = [];

        if (!empty($data)) {
            foreach ($data as $item) {
                $id = $item->$indexAttribute;
                $modelsById[$id] = $item;
            }
        }

        if ($post && is_array($post)) {
            foreach ($post[$indexAttribute] as $i => $index) {
                if (isset($modelsById[$index])) {
                    $models[] = $modelsById[$index];
                } else {
                    $model = new $modelClass;
                    $models[] = $model;
                }
            }
        } else {
            $models[] = new $modelClass;
        }

        unset($formName, $post, $modelsById);

        return $models;
    }

    public static function multisave($models)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($models as $model) {
                if (!$model->save()) {
                    throw new Exception('Ошибка сохранения модели');
                }
            }
            $transaction->commit();
            return true;
        } catch (Exception $e) {
            $transaction->rollBack();
            return false;
        }
    }

}