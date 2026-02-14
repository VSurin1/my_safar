<?php

use yii\widgets\ActiveForm;

/* @var $models */
/* @var $form ActiveForm */
/* @var $inputClass string */
/* @var $btnClass string */
/* @var $ulClass string */
/* @var $inputGroupClass string */
/* @var $fieldsHidden array */
/* @var $labelField string */
?>

<div class="<?= $inputGroupClass ?>">
    <input
            type="text"
            class="<?= $inputClass ?>"
            data-attribute-name="<?= $labelField ?>"
            data-model-name="<?= basename(str_replace('\\', '/', $models[0]::className())) ?>">

    <button class="<?= $btnClass ?>"
            type="button">
        Добавить
    </button>
</div>
<ul class="<?= $ulClass ?>">
    <?php if (!empty($models[0]->$labelField)) { ?>
        <?php foreach ($models as $key => $item) { ?>
            <li>
                <?= $item->$labelField ?>
                <i class="bx bx-trash form-repeat-text-trash ms-3 font-15 cursor-pointer"></i>

                <?php foreach ($fieldsHidden as $fieldName) { ?>
                    <?= $form->field($item, "[$key]$fieldName")->hiddenInput()->label(false) ?>
                <?php } ?>
            </li>
        <?php } ?>
    <?php } ?>
</ul>


<?php

$btnClass = str_replace(' ', '.', $btnClass);
$inputClass = str_replace(' ', '.', $inputClass);
$ulClass = str_replace(' ', '.', $ulClass);

$js = "
	$('.".$btnClass."').on('click', function() {
		let fieldText = $('.".$inputClass."');
		if (fieldText.val() == '') {
			return false;
		}

		let modelName = $('.".$inputClass."').data('model-name');
		let attributeName = $('.".$inputClass."').data('attribute-name');
		let i = $('.".$ulClass." li').length || 0;

		let input = document.createElement('input');
		input.type = 'hidden';
		input.name = modelName + '[' + i + '][' + attributeName + ']';
		input.value = fieldText.val();

		let container = document.querySelector('.".$ulClass."');

		let li = document.createElement('li');
		li.innerHTML = input.value;

		let icon = document.createElement('i');
		icon.className = 'bx bx-trash form-repeat-text-trash cursor-pointer ms-3 font-15';

		li.appendChild(icon);
		li.appendChild(input);
		container.appendChild(li);
		fieldText.val('');
	});

	$('.".$ulClass."').on('click', '.form-repeat-text-trash', function() {
		$(this).closest('li').remove();
	});
";
$this->registerJs($js);
?>