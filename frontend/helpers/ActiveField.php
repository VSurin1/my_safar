<?php


namespace frontend\helpers;


use yii\helpers\Html;

class ActiveField extends \kartik\form\ActiveField
{
    public static function getFormatterForRadioList($externalWrapperOptions = [])
    {
        if (!isset($externalWrapperOptions['class'])) {
            $externalWrapperOptions['class'] = 'col-lg-4';
        }

        return function ($index, $label, $name, $checked, $value) use ($externalWrapperOptions) {
            $id = strtolower(preg_replace('/[^a-zA-Z0-9=\s—–-]+/u', '-', $name)) . '-' . $index;
            $labelOpts = [
                'class' => 'form-check-label',
            ];
            $opts = [
                'id' => $id,
                'data-index' => $index,
                'value' => $value,
                'class' => 'form-check-input',
            ];
            $wrapperOptions = [
                'class' => [
                    'form-check',
                    'form-check-inline',
                ],
            ];
            $out = Html::radio($name, $checked, $opts);
            $out .= Html::label($label, $opts['id'], $labelOpts);
            $out = Html::tag('div', $out, $wrapperOptions);
            return Html::tag('div', $out, $externalWrapperOptions);
        };
    }
}