<?php
    $dateRegister = Yii::$app->user->identity->created_at;
    $dateRegister = Yii::$app->formatter->asDate($dateRegister, 'php:F j, Y');
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="/"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Рекомендации</li>
            </ol>
        </nav>
    </div>
</div>
<div class="">
    <div class="">
        <div class="container py-2">
            <h2 class="font-weight-light text-center text-blue py-3">Процесс сотрудничества</h2>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col">&nbsp;</div>
                        <div class="col" style="margin-left: 2px;">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
						<span class="badge rounded-pill bg-blue border" style="background-color: rgb(27 79 109)!important;">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title text-white" style="
											    text-decoration: line-through;
											">Регистрация</h4>
                            <p class="card-text">
                                Вы успешно прошли регистрацию и стали нашим партнером.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
                        <span class="badge rounded-pill bg-blue">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card border-light shadow radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title text-white">Создание виджета</h4>
                            <p class="card-text">
                                Опубликуйте свой виджет в партнерской программе
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
                        <span class="badge rounded-pill bg-blue">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card border-light shadow radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title text-white">Размещение</h4>
                            <p class="card-text">
                                Разместите виджет у себя на сайте
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
                        <span class="badge rounded-pill bg-blue">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card border-light shadow radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title text-white">Пополнение баланса</h4>
                            <p class="card-text">
                                Для старта продаж через виджет баланс должен быть положительный
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
                        <span class="badge rounded-pill bg-blue border">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title">
                                Продажа
                            </h4>
                            <p>
                                Ваш тур был куплен через ваш виджет
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
                        <span class="badge rounded-pill bg-blue border">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title">Выплата</h4>
                            <p>
                                Средства поступили вам на счет
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-auto text-center flex-column d-none d-sm-flex">
                    <div class="row h-50">
                        <div class="col border-end">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                    <h5 class="m-2">
                        <span class="badge rounded-pill bg-blue border">&nbsp;</span>
                    </h5>
                    <div class="row h-50">
                        <div class="col">&nbsp;</div>
                        <div class="col">&nbsp;</div>
                    </div>
                </div>
                <div class="col py-2">
                    <div class="card radius-15">
                        <div class="card-body">
                            <div class="float-end"><?=  $dateRegister ?></div>
                            <h4 class="card-title">Отлично!</h4>
                            <p>
                                Продолжайте продажи
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <br><br><br><br><br><br>
        </div>
    </div>
</div>