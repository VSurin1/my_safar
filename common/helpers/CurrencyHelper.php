<?php

namespace common\helpers;

use common\models\ExchangeRate;
use common\models\HotelRoom;
use common\models\UserTransaction;
use Yii;

class CurrencyHelper
{
    const STATUS_CANCEL = 0;
    const STATUS_WAIT_CONFIRM_EMAIL = 1;
    const STATUS_WAIT_MODERATOR = 2;
    const STATUS_CONFIRMED = 3;
    const STATUS_DONE = 4;
    const STATUS_PAID = 5;
    const STATUS_WAIT_PAID = 6;

    public static function getCurrentCurrency(): string
    {
        return self::getCurrencySymbolFromCode(Yii::$app->session->get('currency') ?? 'usd');
    }

    public static function getPriceFormat($status, $id, $fullPrice)
    {
        if (in_array($status, [self::STATUS_PAID, self::STATUS_DONE])) {
            $userTransaction = UserTransaction::findOne(['order_id' => $id]);

            $currency = $userTransaction->userTransactionCurrency->currency;
            return Yii::$app->formatter->asCurrency($userTransaction->userTransactionCurrency->amount, $currency);
        }

        $currency = Yii::$app->session->get('currency') ? Yii::$app->session->get('currency') : 'usd';
        $modelExchangeRate = ExchangeRate::findOne(['slug' => $currency]);

        $result = $fullPrice * $modelExchangeRate->rate;

        return Yii::$app->formatter->asCurrency($result, CurrencyHelper::currentCurrencySymbol());
    }

    public static function convertToCurrentCurrency($price, $withSymbol = true)
    {
        //todo
        $symbol = self::currentCurrencySymbol();
        if ($symbol === 'COM') {
            $symbol = 'KGS';
        }

        $modelExchangeRate = ExchangeRate::findOne(['slug' => $symbol]);
        $result = $price * $modelExchangeRate->rate;

        $result = round($result);

        if ($withSymbol) {
            return Yii::$app->formatter->asCurrency($result, self::currentCurrencySymbol());
        }

        return $result;
    }

    public static function convertCurrency($price, $fromCurrency, $toCurrency, $isSymbol = false)
    {
        if ($fromCurrency === $toCurrency) {
            return $price;
        }

        $fromRate = ExchangeRate::findOne(['slug' => $fromCurrency])->rate;
        $toRate = ExchangeRate::findOne(['slug' => $toCurrency])->rate;

        $convertedPrice = round($price * ($toRate / $fromRate), 2);

        $toCurrency = $toCurrency === 'kgs' ? 'KGS' : $toCurrency;

        return $isSymbol
            ? Yii::$app->formatter->asCurrency($convertedPrice, $toCurrency)
            : $convertedPrice;
    }

    public static function getCurrencySymbolFromCode(string $currencyCode): string
    {
        $currencyCode = mb_strtoupper($currencyCode);
        $currencySymbols = self::getCurrencySymbols();

        return $currencySymbols[$currencyCode];
    }

    //TODO make from local
    private static function getCurrencySymbols(): array
    {
        return [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'KZT' => '₸',
            'KGS' => 'COM',
            'RUB' => 'p',
            'UZS' => 'UZS',
        ];
    }

    static function getSessionCurrency()
    {
        return Yii::$app->session->get('currency') ?? 'usd';
    }

    static function currentCurrencySymbol()
    {
        $symbol = 'USD';
        if (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'rub') {
            $symbol = 'RUB';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'kzt') {
            $symbol = 'KZT';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'kgs') {
            $symbol = 'KGS';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'uzs') {
            $symbol = 'UZS';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') === 'com') {
            $symbol = 'KGS';
        } elseif (!empty(Yii::$app->session->get('currency')) && Yii::$app->session->get('currency') !== 'usd') {
            $symbol = Yii::$app->session->get('currency');
        }

        return $symbol;
    }

    private static function addUsdToPrice($formattedPrice, $currency, $fullPrice)
    {
        if($currency !== strtoupper('USD')) {
            $formattedPrice .= "($fullPrice $)";
        }

        return $formattedPrice;
    }

    /**
     * @param array $data [modelHotelRoom, adults, childrens, babies, numberOfNights]
     * @return float
     */
    public static function getHotelRoomPrice(array $data): float
    {
        $price = $data['modelHotelRoom']->price;
        $price += $data['modelHotelRoom']->price * $data['childrens'];

        if ($data['adults'] > 2) {
            $price += $data['modelHotelRoom']->price_person * ($data['adults'] - 2);
        }

        if ($data['babies'] > 1) {
            $price += $data['modelHotelRoom']->price * ($data['babies'] - 1);
        }

        return $price * $data['numberOfNights'];
    }
}