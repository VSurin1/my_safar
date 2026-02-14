<?php

/* @var $number int */
?>

<div class="p-6 bg-primary-3p rounded-4 border border-neutral-40 mb-10">
    <h4 class="mb-0">Турист <?= $number + 1 ?> </h4>
    <div class="hr-dashed my-5"></div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">ФИО</label>
            <input name="OrderTourist[<?= $number ?>][first_name]" class="widget--user_fio form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="text"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Email</label>
            <input name="OrderTourist[<?= $number ?>][email]" class="widget--user_email form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="email"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Номер телефона</label>
            <input name="OrderTourist[<?= $number ?>][phone]" class="widget--user_phone form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="number"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Пол</label>
            <select name="OrderTourist[<?= $number ?>][gender]" class="widget--user_gender form-control form-control-lg fs-16 py-3 px-5 rounded-pill">
                <option value="1">Мужской</option>
                <option value="2">Женский</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Дата рождения</label>
            <input name="OrderTourist[<?= $number ?>][date_of_birth]" class="widget--user_birthday form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="date"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Серия, паспорт</label>
            <input name="OrderTourist[<?= $number ?>][passport_number]" class="widget--user_passport_series form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="number"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Действителен до</label>
            <input name="OrderTourist[<?= $number ?>][passport_validity_period]" class="widget--user_passport_valid_until form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="date"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Гражданство</label>
            <select name="OrderTourist[<?= $number ?>][nationality]" class="widget--user_gender form-control form-control-lg fs-16 py-3 px-5 rounded-pill">
                <?php foreach (\common\models\Country::getArrayForDropdown() as $key => $item) { ?>
                    <option value="<?= $key ?>"><?= $item ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Фото</label>
            <input name="OrderTourist[<?= $number ?>][imageFile]" class="widget--user_photo form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="file"
                   placeholder="Указать">
        </div>
        <div class="col-md-6">
            <label class="d-block fw-medium clr-neutral-700 fs-18 mb-3">Паспорт</label>
            <input name="OrderTourist[<?= $number ?>][passportFile]"  class="widget--passport form-control form-control-lg fs-16 py-3 px-5 rounded-pill" type="file"
                   placeholder="Указать">
        </div>
    </div>
</div>