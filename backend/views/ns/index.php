<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;

/* @var $this yii\web\View */
/* @var $modelNsForm \common\models\ns\NsForm */

$this->registerCssFile("@web/css/ns/style.css", [
    'depends' => [\backend\assets\AppAsset::class],
]);

$this->title = 'Подключение своего домена';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="ns-body">
    <h1 class="main-title"><?= Html::encode($this->title) ?></h1>

    <div style="padding-bottom: 120px;">
        <div class="row">
            <div class="col-md-3">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <h3 class="profile-username text-center bg-green"
                            style=" padding: 8px 32px; display: flex; margin: 0 auto; align-items: center; justify-content: center; width: min-content; margin-bottom: 5px; border-radius: 35px; "
                        >
                            <?= $data['subscriptionPlan']['name'] ?>
                        </h3>

                        <?php if ($data['subscriptionPlan']['days'] >= 1) { ?>
                            <p class="text-muted text-center">Активный тариф</p>
                        <?php } else { ?>
                            <p class="text-muted text-center">Ожидание активации</p>
                        <?php } ?>
                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>Дата старта:</b> <a class="float-right"><?= $data['subscriptionPlan']['dateStart'] ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Дата оплаты:</b> <a class="float-right"><?= $data['subscriptionPlan']['datePayment'] ?></a>
                            </li>
                            <li class="list-group-item">
                                <b>Цена:</b> <a class="float-right">$<?= $data['subscriptionPlan']['priceAtMonth'] ?>/за месяц</a>
                            </li>
                            <?php if ($data['subscriptionPlan']['days'] >= 1) { ?>
                                <li class="list-group-item">
                                    <b>Осталось:</b> <a class="float-right"><?= $data['subscriptionPlan']['days'] ?> дней</a>
                                </li>
                            <?php } else { ?>
                                <li class="list-group-item">
                                    <b>Статус:</b>
                                    <div class="float-right bg-red br-12" style=" border-radius: 50px; padding: 1px 10px; font-size: 15px; ">
                                        <?= $data['subscriptionPlan']['statusText'] ?>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->

                <!-- /.card -->
            </div>
            <!-- /.col -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header p-2">
                        <h4 style="padding-left: 5px; padding-top: 10px;">
                            Для того чтобы подключить свой домен Вам нужно:
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="row"
                                 style="margin-top: 0px;background: #f4f6f9;border: 1px solid #ced4da;padding: 20px;border-radius: 8px;display: flex;flex-direction: column;">
                                <p style="margin-bottom: 0px;"> 1) Зайти в панель управления Вашего домена (Где у
                                    Вас куплен домен)</p>
                            </div>
                            <div class="row"
                                 style="margin-top: 19px;background: #f4f6f9;border: 1px solid #ced4da;padding: 20px;border-radius: 8px;display: flex;flex-direction: column;">
                                <p style="margin-bottom: 0px;"> 2) Найти раздел "Нейм-сервера (NS)" </p>
                            </div>
                            <div class="row"
                                 style="margin-top: 14px;background: #f4f6f9;border: 1px solid #ced4da;padding: 20px;border-radius: 8px;display: flex;flex-direction: column;">
                                3) Напишите нам свой домен, который Вы хотите использовать
                                <?php $form = ActiveForm::begin([
                                    'id' => 'ns-domain-form',
                                    'method' => 'post',
                                ]); ?>

                                <?= $form->field($modelNsForm, 'domain', [
                                        'template' => '{input}{error}<span class="save-block"></span>',
                                    ])->textInput([
                                        'style' => 'height: 42px; width: 320px; border: 1px solid #ced4da; border-radius: 5px; padding: 0px 15px;',
                                    ])->label(false) ?>

                                <?= Html::submitButton('Сохранить', [
                                    'style' => 'padding: 8px; width: 135px; margin-bottom: 5px; border-radius: 5px; background: #28a745; color: #ffffff; border-top-left-radius: 0px; border-bottom-left-radius: 0px; margin-left: -5px; border: 1px solid #28a745;',
                                ]) ?>

                                <?php ActiveForm::end(); ?>
                            </div>
                            <?php if ($modelNsProps) { ?>
                                <div class="row"
                                     style="margin-top: 19px;background: #f4f6f9;border: 1px solid #ced4da;padding: 20px;border-radius: 8px;display: flex;flex-direction: column;">
                                    <p style="margin-bottom: 8px;"> 4) Указать эти ns: </p>
                                    <p style="margin-bottom: 8px; display: flex; flex-direction: column">
                                        <?php
                                            $key = 1;
                                            foreach ($modelNsProps as $ns) {
                                                echo '<span style="margin-bottom: 10px;"> NS #' . $key . ': ' . '<b>' . $ns .'</b></span>';
                                                $key++;
                                            }
                                        ?>
                                    </p>
                                </div>
                            <?php } ?>
                            <div class="row">
                                <?php if ($checkNs) { ?>
                                    <div class="ui green message"
                                         style="position: relative;min-height: 1em;margin: 1em 0; margin-top: 25px;background: #f8f8f9;line-height: 1.4285em;transition: opacity .1s ease, color .1s ease, background .1s ease, box-shadow .1s ease;border-radius: .28571429rem;box-shadow: 0 0 0 1px #1ebc30 inset, 0 0 0 0 transparent;background-color: #e5f9e7;color: #1ebc30;width: 100%;padding: 20px 30px;">
                                        Для домена уже установлены наши NS, дополнительных действий не требуется.
                                    </div>
                                <?php } else { ?>
                                    <div class="ui grey message"
                                         style="position: relative;min-height: 1em;margin: 1em 0;margin-top: 25px;background: #f8f8f9;line-height: 1.4285em;transition: opacity .1s ease, color .1s ease, background .1s ease, box-shadow .1s ease;border-radius: .28571429rem;background-color: #f4f6f9;border: 1px solid #ccc;color: #6c6c6c;width: 100%;padding: 20px 30px;">
                                        Для домена еще не установлены наши NS
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>

<?php
$script = <<<JS
$('#ns-domain-form').on('beforeSubmit', function(e) {
    e.preventDefault();
    var form = $(this);
    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function(response) {
            if (response.status === 'success') {
                $('.save-block').html(response.message);
                form[0].reset();
            } else {
                $('.save-block').html(response.message);
            }
        }
    });
    return false;
});
JS;
$this->registerJs($script);
?>