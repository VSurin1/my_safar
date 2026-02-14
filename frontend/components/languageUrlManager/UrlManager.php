<?php


namespace frontend\components\languageUrlManager;


use cetver\LanguageUrlManager\UrlManager as BaseUrlManager;
use Yii;
use yii\helpers\ArrayHelper;

class UrlManager extends BaseUrlManager
{
    public $defaultLanguage = null;

    /**
     * @inheritdoc
     */
    public function createUrl($params)
    {
        $request = Yii::$app->getRequest();
        if (!$this->existsLanguageSubdomain) {
            $language = ArrayHelper::remove(
                $params,
                $this->queryParam,
                $request->getQueryParam($this->queryParam)
            );
            $url = \yii\web\UrlManager::createUrl($params);
            if (!in_array($language, $this->languages)) {
                return $url;
            } else {
                $baseUrl = $this->getBaseUrl();
                $baseUrlLength = mb_strlen($baseUrl, Yii::$app->charset);
                if ($baseUrlLength > 0) {
                    $url = mb_substr($url, $baseUrlLength, null, Yii::$app->charset);
                }
                $url = implode(self::SEPARATOR_PATH, [
                    $baseUrl,
                    ($language !== $this->defaultLanguage ? $language : ''),
                    $url,
                ]);
                $pattern = sprintf('#%s{2,}#', self::SEPARATOR_PATH);
                $url = preg_replace($pattern, self::SEPARATOR_PATH, $url);

                return $url;
            }
        } else {
            //TODO: remove subdomain for default lang
            $language = ArrayHelper::remove($params, $this->queryParam);
            if (in_array($language, $this->languages)) {
                $hostChunks = $this->getHostChunks($request);
                if ($hostChunks[0] === self::DOMAIN_WWW) {
                    array_shift($hostChunks);
                }
                if (in_array($hostChunks[0], $this->languages)) {
                    $hostChunks[0] = $language;
                } else {
                    array_unshift($hostChunks, $language);
                }
                $protocol = ($request->getIsSecureConnection()) ? 'https' : 'http';
                $protocol .= '://';
                $host = implode(self::SEPARATOR_HOST, $hostChunks);
                $url = \yii\web\UrlManager::createUrl($params);

                return $protocol . $host . $url;
            }

            return \yii\web\UrlManager::createUrl($params);
        }
    }
}