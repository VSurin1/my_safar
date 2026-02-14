<?php

use frontend\models\form\partner\SignupForm;
use frontend\assets\partner\PartnerAsset;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

PartnerAsset::register($this);

/* @var $model SignupForm */

$this->title = Yii::t('app', 'Партнерам');
?>
<main class="overflow-hidden">
		<div class="row h-100">

			<!-- side area -->
			<div class="slideup side col-md-5 order-c">
				<div class="side-inner">
				</div>
			</div>
			<div class="slidedown col-md-7 h-100">
				<div class="wrapper">
					<div class="contact">
						<i class="fa-solid fa-phone"></i>
						<article>
							<h5><?= Yii::t('app', 'Нужна помощь ?') ?></h5>
							<span><?= Yii::t('app', 'Звонок эксперту') ?>
								+996 558 58 55 55</span>
						</article>
					</div>
                    <?php $form = ActiveForm::begin([
                        'action' => ['/partner/register-ajax/'],
                        'options' => [
                            'class' => 'partner-register-form show-section h-100',
                            'id' => 'steps',
                        ]
                    ]); ?>

						<!-- step 1 -->
						<section class="steps">
							<div class="step-count"><?= Yii::t('app', 'Мы уже почти партнеры, еще несколько минут') ?></div>
							<h2 class="main-heading"><?= Yii::t('app', 'Тип вашей компании?') ?></h2>
							<div class="line-break"></div>

							<!-- form -->
							<fieldset class="form" id="step1">
								<div class="row justify-content-space-between">
									<div class="col-md-6 tab-100">
										<div class="form-radio delay-300ms">
											<input type="radio" name="op1" value="Компания с ограниченной ответственностью">
											<label><?= Yii::t('app', 'Компания с ограниченной ответственностью') ?></label>
										</div>
									</div>
									<div class="col-md-6 tab-100">
										<div class="form-radio ">
											<input type="radio" name="op1" value="Частный предприниматель">
											<label><?= Yii::t('app', 'Частный предприниматель') ?></label>
										</div>
									</div>
									<div class="col-md-6 tab-100">
										<div class="form-radio delay-100ms">
											<input type="radio" name="op1" value="Товарищество">
											<label><?= Yii::t('app', 'Товарищество') ?></label>
										</div>
									</div>
									<div class="col-md-6 tab-100">
										<div class="form-radio delay-200ms">
											<input type="radio" name="op1" value="Корпорация">
											<label><?= Yii::t('app', 'Корпорация') ?></label>
										</div>
									</div>
								</div>
							</fieldset>
							<div class="next-prev-button">
								<button type="button" class="prev"><?= Yii::t('app', 'Назад') ?></button>
								<button type="button" class="next" id="step1btn"><?= Yii::t('app', 'Отправить') ?></button>
							</div>
						</section>

						<!-- step 2 -->
						<section class="steps">

							<!-- form -->
							<fieldset class="form" id="step2">
								<div class="row justify-content-space-between">
									<div class="focus form-text d-flex">
										<div class="text-field-icon">
											<i class="fa-solid fa-user"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[name]', '', ['id' => 'name', 'placeholder' =>  Yii::t('app', 'Имя'), 'required' => true, ]) ?>
										</div>
									</div>
									<div class="focus form-text d-flex">
										<div class="text-field-icon">
											<i class="fa-solid fa-user"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[lastname]', '', ['id' => 'secondname', 'placeholder' =>  Yii::t('app', 'Фамилия'), 'required' => true, ]) ?>
										</div>
									</div>
									<div class="focus form-text d-flex delay-200ms">
										<div class="text-field-icon">
											<i class="fa-solid fa-phone"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[phone]', '', ['id' => 'phone', 'placeholder' =>  Yii::t('app', 'Номер телефона'), 'required' => true, ]) ?>
										</div>
									</div>
									<div class="focus form-text d-flex delay-100ms">
										<div class="text-field-icon">
											<i class="fa-solid fa-envelope"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[email]', '', ['id' => 'mail-email', 'placeholder' => 'Email', 'required' => true, ]) ?>
										</div>
									</div>
									<div class="focus form-text d-flex delay-200ms">
										<div class="text-field-icon">
											<i class="fa-solid fa-location-dot"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[address]', '', ['id' => 'location', 'placeholder' =>  Yii::t('app', 'Адрес'), 'required' => true, ]) ?>
										</div>
									</div>
								</div>
							</fieldset>
							<div class="next-prev-button">
								<button type="button" class="prev"><?= Yii::t('app', 'Назад') ?></button>
                                <?= Html::button(Yii::t('app', 'Отправить'), ['class' => 'btn btn-primary', 'id' => 'step2btn']) ?>
							</div>
						</section>

						<!-- step 3 -->
						<section class="steps">
							<h2 class="main-heading"><?= Yii::t('app', 'Подробнее о компании') ?></h2>
							<div class="line-break"></div>

							<!-- form -->
							<fieldset class="form" id="step3">
								<div class="row justify-content-space-between">
									<div class="focus form-text d-flex delay-200ms">
										<div class="text-field-icon">
											<i class="fa-solid fa-name"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[company_name]', '', ['id' => 'namecompany', 'placeholder' =>  Yii::t('app', 'Название компании'), 'required' => true, ]) ?>
										</div>
									</div>
									<div class="focus form-text d-flex delay-200ms">
										<div class="text-field-icon">
											<i class="fa-solid fa-name"></i>
										</div>
										<div class="text-field-input">
                                            <?= Html::textInput('SignupForm[post_code]', '', ['id' => 'index-company', 'placeholder' =>  Yii::t('app', 'Почтовый индекс'), 'required' => true, ]) ?>
										</div>
									</div>
									<div class="line-break  mt-5 mb-5"></div>
									<h3 class="sub-heading"><?= Yii::t('app', 'Опишите компанию') ?></h3>
                                    <?= Html::textarea('SignupForm[desc]', '', ['class' => 'textarea delay-100ms', 'id' => 'desc', 'required' => true, ]) ?>
								</div>
							</fieldset>
							<div class="next-prev-button">
								<button type="button" class="prev"><?= Yii::t('app', 'Назад') ?></button>
                                <?= Html::button(Yii::t('app', 'Отправить'), ['class' => 'btn btn-partner-register-form btn-primary btn-partner-register', 'id' => 'step3btn']) ?>
							</div>
						</section>

						<!-- step 4 -->
						<section class="steps">
							<!-- form -->
							<fieldset class="form" id="step3">
								<div class="row justify-content-space-between">
									<div class="rating">
										<h3><?= Yii::t('app', 'Ваш опыт продаж?') ?></h3>
										<p><?= Yii::t('app', 'Как вы бы оценили свой уровень продаж') ?></p>
										<div class="star-rating ">
											<i class="star fa-regular fa-star"></i>
											<i class="star fa-regular fa-star"></i>
											<i class="star fa-regular fa-star"></i>
											<i class="star fa-regular fa-star"></i>
											<i class="star fa-regular fa-star"></i>
										</div>
										<div class="line-break mt-5 mb-5"></div>
										<h3><?= Yii::t('app', 'Сколько туров в месяц вы планируете продавать?') ?></h3>
										<div class="score">
											<div class="score-inner delay-100ms">
												<div class="score-point">10</div>
												<div class="score-point">20</div>
												<div class="score-point">30</div>
												<div class="score-point">40</div>
												<div class="score-point">50</div>
												<div class="score-point">60</div>
												<div class="score-point">70</div>
												<div class="score-point">80</div>
												<div class="score-point">90</div>
												<div class="score-point">100</div>
											</div>
											<p><span><?= Yii::t('app', 'Меньше среднего') ?></span><span><?= Yii::t('app', 'Выше среднего') ?></span></p>
										</div>
									</div>
								</div>
							</fieldset>
							<div class="next-prev-button">
								<button type="button" class="prev"><?= Yii::t('app', 'Назад') ?></button>
								<button id="btn-partner-register-finish" type="button" class="apply"><?= Yii::t('app', 'Отправить') ?></button>
							</div>
						</section>
                    <?php ActiveForm::end(); ?>
				</div>
			</div>
		</div>
	</main>

	<div class="bg-partical-2">
		<img src="<?= Yii::getAlias('@web') ?>/img/partner/partical_2.png" alt="Partical">
	</div>

    <section class="thankyou-page">
		<div class="container">
			<img class="thankyou-part" src="<?= Yii::getAlias('@web') ?>/img/partner/partical_3.png" alt="">
			<img class="thankyou-part type-2" src="<?= Yii::getAlias('@web') ?>/img/partner/partical_4.png" alt="">
			<div class="thankyouinner">
				<div class="thumb-image">
					<img src="<?= Yii::getAlias('@web') ?>/img/partner/thankyou.png" alt="">
				</div>
				<div class="thankyou-caption">
					<h2><?= Yii::t('app', 'Спасибо, Ваша заявка отправлена!') ?></h2>
					<span><?= Yii::t('app', 'Мы рассмотрим Вашу заявку на протяжении рабочего дня. По результату Вы получите письмо на почту.') ?></span>
				</div>
				<div class="next-prev-button thankyou-button">
					<a href="https://ourtest.wts.online"
						style=" background: rgb(16 64 80); color: #ffffff; padding: 15px 55px; border-radius: 30px; text-decoration: none; "><?= Yii::t('app', 'На главную') ?></a>
				</div>
			</div>
		</div>
		<div class="bg-partical-1">
			<img src="<?= Yii::getAlias('@web') ?>/img/partner/partical_1.png" alt="partical">
		</div>
		<div class="bg-partical-2">
			<img src="<?= Yii::getAlias('@web') ?>/img/partner/partical_2.png" alt="Partical">
		</div>
	</section>
<style>
    main {
        padding: 70px 0 0 0;
    }
    main .contact article *, main #steps *:not(i) {
        font-family: 'Jost';
    }
    .slidedown {
        z-index: 49;
    }

    .partner-register-form input:-webkit-autofill {
        background-color: transparent !important;
        box-shadow: 0 0 0 50px white inset !important;
    }

    .partner-register-form input:-moz-placeholder {
        background-color: transparent !important;
        box-shadow: 0 0 0 50px white inset !important;
    }

    .partner-register-form input:-ms-input-placeholder {
        background-color: transparent !important;
        box-shadow: 0 0 0 50px white inset !important;
    }
</style>