//Ajax для показа формы редактирования субагента
$(document).on('click', '.sub-agent__btn-show-form-update', function (e) {
	e.preventDefault();

	$.ajax({
		type: "POST",
		data: { 'User[id]': $(this).data('id'), 'ajax': 'sub-agent__btn-show-form-update' },
		url: '/sub-agents/update/',
		success: function (response) {
			$('#v-pills-tabContent').hide();
			$('.update-form__body').html(response);
		}
	});
});

$(document).on('beforeSubmit', '#sub-agent-form-user', function () {
	var $yiiform = $(this);

	$.ajax({
		type: $yiiform.attr('method'),
		url: $yiiform.attr('action'),
		data: $yiiform.serializeArray()
	}).done(function(data) {
		if (data.code === 200) {
			$('#v-pills-user-wrap-tab-' + data.userId).html(data.cardUser);
			$('#v-pills-tabContent').find('.contact-tab-' + data.userId).replaceWith(data.cardUserDetail);
			$('.contact-editform').remove();
			$('#v-pills-tabContent').show();
			swal(translations['Данные обновлены'])
		} else {
			swal(translations['Такой email уже существует']);
		}
	}).fail(function () {
		swal(translations['Не удалось выполнить запрос к серверу'])
	});

	return false;
})

// Ajax добавление нового субагента
$(document).on('beforeSubmit', '#sub-agent-form-add-user', function () {
	var $yiiform = $(this);

	$.ajax({
		type: $yiiform.attr('method'),
		url: $yiiform.attr('action'),
		data: $yiiform.serializeArray(),
		success: function (data) {
			if (data.code === 200) {
				location.reload();
				swal(translations['Субагент был успешно добавлен']);
			} else {
				swal(translations['Такой email уже существует']);
			}
		}
	});

	return false;
})

jQuery(document).ready(function ($) {
	$(".contact-editform").hide()
	$(".more-data").hide()
});

// edit contact

function editContact(index) {

	$("#v-pills-tabContent").hide()
	$(".contact-editform").show()

	var first_name = $(".first_name_" + index).html()
	var last_name = $(".last_name_" + index).html()
	var email_add = $(".email_add_" + index).html()
	$("#first_name").val(first_name)
	$("#last_name").val(last_name)
	$("#email_add").val(email_add)

}

// print contact

function printContact(index) {

	var print_name = $(".first_name_" + index).html()
	var plast_name = $(".last_name_" + index).html()
	var pemail_add = $(".email_add_" + index).html()
	var update_img = $(".update_img_" + index).attr("src")
	$("#printname").html(print_name)
	$("#printlast").html(plast_name)
	$("#printmail").html(pemail_add)
	$("#mailadd").html(pemail_add)
	$("#updateimg").attr("src", update_img)
}

// delete
function deleteContact(id) {
	swal({
		title: translations['Вы уверены?'],
		text: translations['Этот суб агент будет удален.'],
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			window.location.href = "/sub-agents/delete?id=" + id;
		} else {
			swal(translations['Ваш суб агент НЕ удален'])
		}
	})
}
function activeDiv(index) {
	$('.contacts-tabs .nav-link ').removeClass('active show')
	$('.contacts-tabs .tab-content .tab-content-child ').removeClass('active show')
	$('.contact-tab-' + index).addClass('active show');
	$('.contact-editform').remove();
	$('#v-pills-tabContent').show();
}

// upload images

function readURL(input, index) {
	var elems = document.getElementsByClassName('update_img_' + index)
	for (i = 0; i < elems.length; i++) {
		elems[i].src = window.URL.createObjectURL(input.files[0])
	}
};

$('.update-contact').on('click', function (e) {
	$("#v-pills-tabContent").show()
	$(".contact-editform").hide()
})

$('.edit-information').on('click', function (e) {
	$(".more-data").show()
	$(".edit-information").hide()
})

// history 

function history(userId) {
	$.ajax({
		type: "POST",
		data: { 'userId': userId },
		url: '/sub-agents/get-orders/',
		success: function (response) {
			$('#right-history').html(response);
		}
	});

	$("#right-history").toggleClass("show")
};

function closeSubAgentOrderHistory() {
	$("#right-history").removeClass("show")
}

// print modal

function printDiv() {

	var divToPrint = document.getElementById('DivIdToPrint')

	var newWin = window.open('', 'Print-Window')

	newWin.document.open()

	newWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>')

	newWin.document.close()

	setTimeout(function () { newWin.close() }, 10)
}

if (document.querySelector('.sent-message')) {
	const items = document.querySelectorAll('.sent-message')

	items.forEach((item) => {
		item.addEventListener('click', () => {
			swal(translations['Субагенту было отправлено письмо повторно'])
		})
	})
}

$(document).on('click', '.btn-close-sub_agent_form_edit', function() {
	$('.contact-editform').remove();
	$('#v-pills-tabContent').show();
});

function sendMessageSubAgen(userId) {
	$.ajax({
		type: "POST",
		data: { 'User[id]': $(this).data('id'), 'ajax': 'sub-agent__btn-show-form-update' },
		url: '/sub-agents/send-message/?userId=' + userId,
		success: function (response) {
			swal(translations['Сообщение отправлено'])
		}
	});
}