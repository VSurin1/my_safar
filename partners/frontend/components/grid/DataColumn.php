<?php

namespace partners\frontend\components\grid;

use yii\grid\DataColumn AS Column;

class DataColumn extends Column {
    public $template;

    /**
     * {@inheritdoc}
     */
    protected function renderDataCellContent($model, $key, $index)
    {
        $value = $this->getDataCellValue($model, $key, $index);

        if ($this->template !== null) {
            return strtr($this->template, ['{value}' => $value]);
        }

        return $model->{$this->attribute};
    }
}