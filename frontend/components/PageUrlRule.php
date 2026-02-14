<?php

namespace frontend\components;

use common\models\Page;
use yii\base\BaseObject;
use yii\web\UrlRuleInterface;

class PageUrlRule extends BaseObject implements UrlRuleInterface
{

    /**
     * @inheritDoc
     */
    public function parseRequest($manager, $request)
    {
        $pathInfo = trim($request->getPathInfo(), '/');
        if (Page::find()->where(['slug' => $pathInfo, 'enable' => true])->exists()) {
            return ['page/view', [
                'slug' => $pathInfo,
            ]];
        }
        return false;
    }

    /**
     * @inheritDoc
     */
    public function createUrl($manager, $route, $params)
    {
        if ($route === 'page/view') {
            return '/' . $params['slug'] . '/';
        }
        return false;
    }
}