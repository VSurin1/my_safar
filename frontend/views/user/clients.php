<?php

use frontend\assets\UserProfileSettingsAsset;

UserProfileSettingsAsset::register($this);
?>

<div class="page-body">
        <div class="container-fluid">
          <div class="page-header">
            <div class="row">
              <div class="col-sm-6">
                <h3>Мои клиенты</h3>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/">Главная</a></li>
                  <li class="breadcrumb-item active">Клиенты</li>
                </ol>
              </div>
            </div>
          </div>
          <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addClient"
            style="width: 220px;height: 43px;">Добавить клиента</button>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid" style='margin-top: 25px;'>
          <div class="card card-client" style='padding: 30px;'>
            <h3 style='margin-bottom: 8px;'>Список клиентов</h3>
            <p style='margin-bottom: 18px;'>Вы можете добавить список клиентов. Который можно будет использовать при
              заказе. Данные клиента будут автоматически подставляться в форму при вашем заказе.</p>
            <div class="card-client__union">
              <div class="card__block">
                <div class="card custom-card">
                  <div class="card-header pb-0"><img class="img-fluid" src="../assets/images/other-images/b.jpeg"
                      alt="">
                  </div>
                  <div class="card-profile"><img class="rounded-circle" src="../assets/images/dashboard/1.png" alt="">
                  </div>
                  <div class="text-center profile-details">
                    <h4>
                      <a href="social-app.html" alt="" data-bs-original-title="" title="">Петр Петров Петрович</a>
                    </h4>
                    <a href="javascript:void(0)" class="btn btn-success btn-sm btn-block active"
                      style='margin-top: 15px;' data-bs-toggle="modal" data-bs-target="#info"> <i
                        class="icofont icofont-plus-circle"></i> О клиенте</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Container-fluid Ends-->
      </div>
</div>

      <div class="modal fade" id="addClient" tabindex="-1" role="dialog" aria-labelledby="addClient" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Добавление клиента</h5>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-3 m-form__group">
              <label class="form-label">Пол</label>
              <div class="input-group  form-control-error" style='margin-left: 5px;'>
                <div class="form-group m-checkbox-inline mb-0 custom-radio-ml">
                  <div class="radio radio-primary">
                    <input id="radioinline1" type="radio" name="radio1" value="option1">
                    <label class="mb-0" for="radioinline1">Мужской</label>
                  </div>
                  <div class="radio radio-primary">
                    <input id="radioinline2" type="radio" name="radio1" value="option1">
                    <label class="mb-0" for="radioinline2">Женский</label>
                  </div>
                </div>
                <span class="form-control-error-text">Поле обязательное</span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3 m-form__group">
                <label class="form-label">Фамилия</label>
                <div class="input-group  form-control-error"><span class="input-group-text"><i
                      class="icofont icofont-pencil-alt-5"></i></span>
                  <input class="form-control" type="text" placeholder="Указать">
                  <span class="form-control-error-text">Поле обязательное</span>
                </div>
              </div>
              <div class="col-md-6 mb-3 m-form__group">
                <label class="form-label">Имя</label>
                <div class="input-group  form-control-error"><span class="input-group-text"><i
                      class="icofont icofont-pencil-alt-5"></i></span>
                  <input class="form-control" type="text" placeholder="Указать">
                  <span class="form-control-error-text">Поле обязательное</span>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3 m-form__group">
                <label class="form-label">Отчество</label>
                <div class="input-group  form-control-error"><span class="input-group-text"><i
                      class="icofont icofont-pencil-alt-5"></i></span>
                  <input class="form-control" type="text" placeholder="Указать">
                  <span class="form-control-error-text">Поле обязательное</span>
                </div>
              </div>
              <div class="col-md-6 mb-3 m-form__group">
                <label class="form-label">Дата рождения</label>
                <div class="input-group  form-control-error"><span class="input-group-text"><i
                      class="icofont icofont-pencil-alt-5"></i></span>
                  <input class="datepicker-here form-control digits" type="text" data-language="en">
                  <span class="form-control-error-text">Поле обязательное</span>
                </div>
              </div>
            </div>
            <div class="mb-3 m-form__group">
              <label class="form-label">Почта</label>
              <div class="input-group  form-control-error"><span class="input-group-text"><i
                    class="icofont icofont-pencil-alt-5"></i></span>
                <input class="form-control" type="mail" placeholder="Указать">
                <span class="form-control-error-text">Поле обязательное</span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3 m-form__group">
                <label class="form-label">Серия/Номер (Паспорт)</label>
                <div class="input-group  form-control-error"><span class="input-group-text"><i
                      class="icofont icofont-pencil-alt-5"></i></span>
                  <input class="form-control" type="mail" placeholder="Указать">
                  <span class="form-control-error-text">Поле обязательное</span>
                </div>
              </div>
              <div class="col-md-6 mb-3 m-form__group">
                <label class="form-label">Действителен до (Паспорт)</label>
                <div class="input-group  form-control-error"><span class="input-group-text"><i
                      class="icofont icofont-pencil-alt-5"></i></span>
                  <input class="datepicker-here form-control digits" type="text" data-language="en">
                  <span class="form-control-error-text">Поле обязательное</span>
                </div>
              </div>
            </div>
            <div class="mb-3 m-form__group form-control-error">
              <label class="form-label">Гражданство (Страна)</label>
              <select class="js-example-basic-single col-sm-12">
                <optgroup>
                  <option value="Турция">Турция</option>
                  <option value="Турция">Турция</option>
                  <option value="Турция">Турция</option>
                  <option value="Турция">Турция</option>
                  <option value="Турция">Турция</option>
                </optgroup>
              </select>
              <span class="form-control-error-text">Поле обязательное</span>
            </div>
            <div class="row">
              <div class="col-md-6 m-form__group form-control-error">
                <label class="form-label">Паспорт</label>
                <div class="dropzone digits dz-clickable" id="singleFileUpload" action="/upload.php"
                  style=" height: 150px; display: flex; align-items: center; cursor: pointer;">
                  <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                    <h6>Добавьте паспорт</h6>
                  </div>
                </div>
                <span class="form-control-error-text" style="right: 21px;">Поле обязательное</span>
              </div>
              <div class="col-md-6 m-form__group form-control-error">
                <label class="form-label">Фото</label>
                <div class="dropzone digits dz-clickable" id="singleFileUpload" action="/upload.php"
                  style=" height: 150px; display: flex; align-items: center; cursor: pointer;">
                  <div class="dz-message needsclick"><i class="icon-cloud-up"></i>
                    <h6>Добавьте фото</h6>
                  </div>
                </div>
                <span class="form-control-error-text" style="right: 21px;">Поле обязательное</span>
              </div>
            </div>
            <button class="btn btn-primary" type="submit"
              style='margin-left: auto; display: block;margin-top: 25px;'>Добавить</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="info" tabindex="-1" role="dialog" aria-labelledby="info" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Информация о вашем клиенте</h5>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <h5 style='margin-bottom: 12px;'>Имя Фамилия</h5>
          <div class="row details">
            <div class="col-6 mb-3"><span>Пол </span></div>
            <div class="col-6 font-primary mb-3">Мужской </div>
            <div class="col-6 mb-3"><span>Имя </span></div>
            <div class="col-6 font-primary mb-3">Петр </div>
            <div class="col-6 mb-3"><span>Фамилия </span></div>
            <div class="col-6 font-primary mb-3">Петров </div>
            <div class="col-6 mb-3"><span>Отчество </span></div>
            <div class="col-6 font-primary mb-3">Петрович </div>
            <div class="col-6 mb-3"><span>Почта </span></div>
            <div class="col-6 font-primary mb-3">mail@com.ua </div>
            <div class="col-6 mb-3"> <span>Дата рождения</span></div>
            <div class="col-6 font-primary mb-3">11.05.1987</div>
            <div class="col-6 mb-3"> <span>Серия/номер паспорта</span></div>
            <div class="col-6 font-primary mb-3">HD123111</div>
            <div class="col-6 mb-3"> <span>Действителен до (Паспорт)</span></div>
            <div class="col-6 font-primary mb-3">11.07.2038</div>
            <div class="col-6 mb-3"> <span>Гражданство (Страна)</span></div>
            <div class="col-6 font-primary mb-3">Турецкое</div>
            <div class="col-6 mb-3"> <span>Паспорт (Ссылка)</span></div>
            <div class="col-6 font-primary mb-3"><a href="#" target="_blank">link.here</a></div>
            <a href="javascript:void(0)" class="btn btn-danger btn-lg"
              style=" width: 150px; font-size: 14px; margin-left: auto; margin-top: 12px; margin-right: 10px; "> <span
                class="icon-archive" style=" margin-right: 10px; "></span>Удалить</a>
          </div>
        </div>
      </div>
    </div>
  </div>