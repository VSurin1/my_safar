<?php

namespace common\widgets;

use yii\base\Widget;

class RepeatTextField extends Widget
{
    public $inputGroupClass = 'input-group mb-3';
    public $inputClass;
    public $btnClass;
    public $ulClass;
    public $form;
    public $models;
    public $fieldsHidden;
    public $labelField;

    public function init()
    {
        parent::init();

        if ($this->inputGroupClass === null) {
            $this->inputGroupClass = 'input-group mb-3';
        }

        if ($this->inputClass === null) {
            $this->inputClass = 'form-control form-repeat-text-field';
        }

        if ($this->btnClass === null) {
            $this->btnClass = 'btn btn-light form-repeat-text-field-btn';
        }

        if ($this->ulClass === null) {
            $this->ulClass = 'form-repeat-text-field-ul';
        }
    }

    public function run()
    {
        return $this->render('repeat-text-field/repeat-text-field', [
            'inputGroupClass' => $this->inputGroupClass,
            'inputClass' => $this->inputClass,
            'btnClass' => $this->btnClass,
            'ulClass' => $this->ulClass,
            'form' => $this->form,
            'models' => $this->models,
            'fieldsHidden' => $this->fieldsHidden,
            'labelField' => $this->labelField,
        ]);
    }
}