<?php

namespace frontend\components\geo;

use common\models\Country;
use Yii;
use yii\base\BaseObject;
use yii\web\Cookie;

/**
 * Class Geo
 * @property-read string $countryName
 * @property string $countryCode
 * @property-read string $countryLanguageCode
 * @property-read string $currencyTitle
 */
class Geo extends BaseObject
{
    private $_countryName = null;
    private $_countryCode = null;
    private $_countryLanguageCode = null;
    private $_currencyTitle = 'usd';

    private function updateParams()
    {
        $localeSettings = Country::find()->select(['{{%country}}.title', '{{%language}}.code', '{{%exchange_rate}}.title as currency'])
            ->joinWith('language', false)
            ->joinWith('exchangeRate', false)
            ->where(['{{%country}}.code' => $this->_countryCode])->asArray()->one();

        $this->_countryName = $localeSettings['title'];
        $this->_countryLanguageCode = $localeSettings['code'];
        $this->_currencyTitle = ($localeSettings['currency'] ? $localeSettings['currency'] : Yii::$app->params['defaultCurrency']);
    }

    /**
     * @param string $countryCode
     */
    public function setCountryCode($countryCode)
    {
        Yii::$app->session->set('country-code', $countryCode);
        $this->setCountryCodeCookie($countryCode);
        $this->_countryCode = $countryCode;
        $this->updateParams();
    }

    private function getCountryCodeFromSession()
    {
        $countryCode = Yii::$app->session->get('country-code');
        if (!$countryCode) {
            $countryCode = $this->getCountryCodeFromCookies();
            Yii::$app->session->set('country-code', $countryCode);
        }
        return $countryCode;
    }

    private function getCountryCodeFromCookies()
    {
        $countryCode = Yii::$app->request->cookies->getValue('country-code');
        if (!$countryCode) {
            $countryCode = $this->detectCountry();
            if (!Country::find()->where(['code' => $countryCode])->exists()) {
                $countryCode = Yii::$app->params['defaultCountry'];
            }
            $this->setCountryCodeCookie($countryCode);
        }
        return $countryCode;
    }

    private function setCountryCodeCookie($value)
    {
        Yii::$app->response->cookies->add(new Cookie([
            'name' => 'country-code',
            'value' => $value,
            'expire' => strtotime('+1 year'),
            'path' => '/',
            'secure' => Yii::$app->request->isSecureConnection,
            'httpOnly' => true,
        ]));
    }

    private function detectCountry()
    {
        $ip = Yii::$app->geoip->ip();
        return $ip->isoCode;
    }

    /**
     * @return string
     */
    public function getCountryName()
    {
        return $this->_countryName;
    }

    /**
     * @return string
     */
    public function getCountryLanguageCode()
    {
        return $this->_countryLanguageCode;
    }

    /**
     * @return string
     */
    public function getCurrencyTitle()
    {
        return $this->_currencyTitle;
    }
}