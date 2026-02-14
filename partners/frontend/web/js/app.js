$(function() {
	"use strict";


	try {
		new PerfectScrollbar(".header-message-list"), new PerfectScrollbar(".header-notifications-list"), $(".mobile-search-icon").on("click", function() {
			$(".search-bar").addClass("full-search-bar")
		}), $(".search-close").on("click", function() {
			$(".search-bar").removeClass("full-search-bar")
		}), $(".mobile-toggle-menu").on("click", function() {
			$(".wrapper").addClass("toggled")
		}), $(".toggle-icon").click(function() {
			$(".wrapper").hasClass("toggled") ? ($(".wrapper").removeClass("toggled"), $(".sidebar-wrapper").unbind("hover")) : ($(".wrapper").addClass("toggled"), $(".sidebar-wrapper").hover(function() {
				$(".wrapper").addClass("sidebar-hovered")
			}, function() {
				$(".wrapper").removeClass("sidebar-hovered")
			}))
		}), $(document).ready(function() {
			$(window).on("scroll", function() {
				$(this).scrollTop() > 300 ? $(".back-to-top").fadeIn() : $(".back-to-top").fadeOut()
			}), $(".back-to-top").on("click", function() {
				return $("html, body").animate({
					scrollTop: 0
				}, 600), !1
			})
		});
	} catch (e) {

	}

	$(document).ready(function () {
		$(window).on("scroll", function () {
			if ($(this).scrollTop() > 60) {
				$('.topbar').addClass('bg-dark');
			} else {
				$('.topbar').removeClass('bg-dark');
			}
		});
		$('.back-to-top').on("click", function () {
			$("html, body").animate({
				scrollTop: 0
			}, 600);
			return false;
		});
	});


	$(function() {
		for (var e = window.location, o = $(".metismenu li a").filter(function() {
				return this.href == e
			}).addClass("").parent().addClass("mm-active"); o.is("li");) o = o.parent("").addClass("mm-show").parent("").addClass("mm-active")
	}), $(function() {
		$("#menu").metisMenu()
	}), $(".chat-toggle-btn").on("click", function() {
		$(".chat-wrapper").toggleClass("chat-toggled")
	}), $(".chat-toggle-btn-mobile").on("click", function() {
		$(".chat-wrapper").removeClass("chat-toggled")
	}), $(".email-toggle-btn").on("click", function() {
		$(".email-wrapper").toggleClass("email-toggled")
	}), $(".email-toggle-btn-mobile").on("click", function() {
		$(".email-wrapper").removeClass("email-toggled")
	}), $(".compose-mail-btn").on("click", function() {
		$(".compose-mail-popup").show()
	}), $(".compose-mail-close").on("click", function() {
		$(".compose-mail-popup").hide()
	}), $(".switcher-btn").on("click", function() {
		$(".switcher-wrapper").toggleClass("switcher-toggled")
	}), $(".close-switcher").on("click", function() {
		$(".switcher-wrapper").removeClass("switcher-toggled")
	});

	try {
		$('#theme1').click(theme1);
		$('#theme2').click(theme2);
		$('#theme3').click(theme3);
		$('#theme4').click(theme4);
		$('#theme5').click(theme5);
		$('#theme6').click(theme6);
		$('#theme7').click(theme7);
		$('#theme8').click(theme8);
		$('#theme9').click(theme9);
		$('#theme10').click(theme10);
		$('#theme11').click(theme11);
		$('#theme12').click(theme12);
		$('#theme13').click(theme13);
		$('#theme14').click(theme14);
		$('#theme15').click(theme15);

		function theme1() {
			$('body').attr('class', 'bg-theme bg-theme1');
		}

		function theme2() {
			$('body').attr('class', 'bg-theme bg-theme2');
		}

		function theme3() {
			$('body').attr('class', 'bg-theme bg-theme3');
		}

		function theme4() {
			$('body').attr('class', 'bg-theme bg-theme4');
		}

		function theme5() {
			$('body').attr('class', 'bg-theme bg-theme5');
		}

		function theme6() {
			$('body').attr('class', 'bg-theme bg-theme6');
		}

		function theme7() {
			$('body').attr('class', 'bg-theme bg-theme7');
		}

		function theme8() {
			$('body').attr('class', 'bg-theme bg-theme8');
		}

		function theme9() {
			$('body').attr('class', 'bg-theme bg-theme9');
		}

		function theme10() {
			$('body').attr('class', 'bg-theme bg-theme10');
		}

		function theme11() {
			$('body').attr('class', 'bg-theme bg-theme11');
		}

		function theme12() {
			$('body').attr('class', 'bg-theme bg-theme12');
		}
	} catch (e) {

	}

	$('.single-select').select2({
		theme: 'bootstrap4',
		width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
		placeholder: $(this).data('placeholder'),
		allowClear: Boolean($(this).data('allow-clear')),
	});
	$('.multiple-select').select2({
		theme: 'bootstrap4',
		width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
		placeholder: $(this).data('placeholder'),
		allowClear: Boolean($(this).data('allow-clear'))
	});

	try {
		tinymce.init({
			selector: '#mytextarea',
			language : "ru",
		});

		tinymce.init({
			selector: '#mytextarea1',
			language : "ru",
		});
	} catch (e) {

	}

	try {
		$('.wrapper-tour-core-main-image-file_input').on('click', function() {
			$('#tour-core-main-image-file_input').click();
		})

		$('#tour-core-main-image-file_input').change(function(){
			let input = this;
			if (input.files && input.files[0]) {
				let reader = new FileReader();

				reader.onload = function (e) {
					$('.tour-core-main-image-img').attr('src', e.target.result);
				};

				reader.readAsDataURL(input.files[0]);
				$('.tour-core-main-image-preview').show();
			}
		});

		$('.datepicker').pickadate({
			selectMonths: true,
			selectYears: true
		}), $('.timepicker').pickatime();
	} catch (e) {

	}

	try {
		$('#date-time').bootstrapMaterialDatePicker({
			format: 'YYYY-MM-DD HH:mm'
		});
		$('#date').bootstrapMaterialDatePicker({
			time: false
		});
		$('.dataMaterialDatePicker').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date1').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date2').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date3').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date4').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date5').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date6').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date7').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date8').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date9').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date10').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date11').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date12').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date13').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date14').bootstrapMaterialDatePicker({
			time: false
		});
		$('#date15').bootstrapMaterialDatePicker({
			time: false
		});
		$('.timeMaterialDatePicker').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time1').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time2').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time3').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time4').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time5').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time6').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time7').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time8').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time9').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time10').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time11').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time12').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time13').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time14').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
		$('#time15').bootstrapMaterialDatePicker({
			date: false,
			format: 'HH:mm'
		});
	} catch (e) {

	}
});

$(document).ready(function () {
	$(document).ready(function () {
		// Toolbar extra buttons
		var btnFinish = $('<button></button>').text('Finish').addClass('btn btn-info').on('click', function () {
			alert('Finish Clicked');
		});
		var btnCancel = $('<button></button>').text('Cancel').addClass('btn btn-danger').on('click', function () {
			$('#smartwizard').smartWizard("reset");
		});
		var btnSubmit = $('<button type="submit"></button>').text('Сохранить').addClass('btn btn-success d-none');
		// Step show event
		$("#smartwizard").on("showStep", function (e, anchorObject, stepNumber, stepDirection, stepPosition) {
			$("#prev-btn").removeClass('disabled');
			$("#next-btn").removeClass('disabled');
			$("#smartwizard .btn-success").addClass('d-none');
			if (stepPosition === 'first') {
				$("#prev-btn").addClass('disabled');
			} else if (stepPosition === 'last') {
				$("#next-btn").addClass('disabled');
				$("#smartwizard .btn-success").removeClass('d-none');
			} else {
				$("#prev-btn").removeClass('disabled');
				$("#next-btn").removeClass('disabled');
			}
		});
		// Smart Wizard
		$('#smartwizard').smartWizard({
			selected: 0,
			theme: 'dots',
			transition: {
				animation: 'slide-horizontal', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
			},
			toolbarSettings: {
				toolbarPosition: 'both', // both bottom
				toolbarExtraButtons: [btnFinish, btnCancel, btnSubmit]
			}
		});
		// External Button Events
		$("#reset-btn").on("click", function () {
			// Reset wizard
			$('#smartwizard').smartWizard("reset");
			return true;
		});
		$("#prev-btn").on("click", function () {
			// Navigate previous
			$('#smartwizard').smartWizard("prev");
			return true;
		});
		$("#next-btn").on("click", function () {
			// Navigate next
			$('#smartwizard').smartWizard("next");
			return true;
		});
		// Demo Button Events
		$("#got_to_step").on("change", function () {
			// Go to step
			var step_index = $(this).val() - 1;
			$('#smartwizard').smartWizard("goToStep", step_index);
			return true;
		});
		$("#is_justified").on("click", function () {
			// Change Justify
			var options = {
				justified: $(this).prop("checked")
			};
			$('#smartwizard').smartWizard("setOptions", options);
			return true;
		});
		$("#animation").on("change", function () {
			// Change theme
			var options = {
				transition: {
					animation: $(this).val()
				},
			};
			$('#smartwizard').smartWizard("setOptions", options);
			return true;
		});
		$("#theme_selector").on("change", function () {
			// Change theme
			var options = {
				theme: $(this).val()
			};
			$('#smartwizard').smartWizard("setOptions", options);
			return true;
		});
	});
});

$(document).ready(function () {
	$('#image-uploadify').imageuploadify();
})

try {
	new PerfectScrollbar('.product-list');
	new PerfectScrollbar('.customers-list');
} catch (e) {

}

$(window).on('load', function() {
	$('.select2-search.select2-search--inline').on('click', function(event) {
		event.stopPropagation();
		event.preventDefault();
	});
});


$('.tour-image-gallery .tour-core-main-image-btn').on('click', function() {
	$(this).parent('.imageuploadify-container').remove();
});