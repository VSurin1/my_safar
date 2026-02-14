<?php

use yii\helpers\Html;
use yii\helpers\Url;
use kartik\select2\Select2;

$this->title = 'Регистрация пользователей';
$this->params['breadcrumbs'][] = $this->title;

$roles = [
    'accountant' => 'Бухгалтер',
    'admin' => 'Администратор',
    'agent' => 'Агент',
    'manager' => 'Менеджер',
];
?>

<div class="registry-user-index col-md-6">

    <h1><?= Html::encode($this->title) ?></h1>

    <form id="roles-form">
        <?= Select2::widget([
        'name' => 'roleValue',
        'data' => $roles,
        'options' => [
            'placeholder' => 'Выберите роль',
            'id' => 'roles-dropdown',
        ],
        'pluginOptions' => [
            'allowClear' => true,
        ],
        ]); ?>
    </form>

    <div id="registry-form-container"></div>

</div>

<style>
    .select2-container .select2-selection--single .select2-selection__rendered {
        margin-top: 0;
    }
    .form-control {
        border-radius: 4px;
    }
    #roles-form {
        margin-bottom: 25px;
    }
</style>

<?php
$this->registerJs('
    $("#roles-dropdown").change(function(){
        var role = $(this).val();
        
         $.ajax({
            url: "' . Url::to(['registry-user/render-registry-form']) . '",
            type: "GET",
            data: { role: role },
            success: function(response) {
                $("#registry-form-container").html("");
                $("#registry-form-container").html(response);
            }
        });
    });
');
?>