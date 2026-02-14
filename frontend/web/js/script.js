"use strict";
// change theme 
(function () {
  $('#change-theme').on('change', function () {
    $('body').toggleClass('dark')
  })
})();

// header

(function () {
  $('.burger__icon').on('click', function () {
    $(this).toggleClass('active');
    $('.mob-menu').slideToggle();
    $('body').toggleClass('overlay')
  });
  $('.header__profile').on('click', function () {
    $('.profile-menu').slideToggle()
  })

  document.addEventListener('click', function (e) {
    if ((!e.target.closest('.header__profile')) && (!e.target.closest('.profile-menu')) || (e.target.closest('.profile-menu__btn'))) {
      $('.profile-menu').slideUp();
    }
  })

  

  const mobmenuAddedNav = () => {
    const windowWidth = $(window).width();
    if (windowWidth <= 992) {
      $('.mob-menu__content').prepend($('.header__nav'))
      $('.mob-menu__content').append($('.mr-5'))
      $('.mob-menu__content').append($('.header__lang'))
      $('.mob-menu__top').prepend($('.switch-theme'))
    } else {
      $('.header__logo').after($('.header__nav'))
    }
  }
  const mobmenuAddedOther = () => {
    const windowWidth = $(window).width();
    if (windowWidth <= 768) {
       $('.mob-menu__content').append($('.mr-5'))
      $('.mob-menu__content').append($('.header__lang'))
      $('.mob-menu__top').prepend($('.switch-theme'))
    } else {
      $('.profile').after($('.header__lang'))
      $('.profile').before($('.switch-theme'))
    }
  }
  mobmenuAddedNav()
  mobmenuAddedOther()
  $(window).on('resize', function () {
    mobmenuAddedNav();
    mobmenuAddedOther();
  })

})();
// costum-select
(function () {
  $('.custom-select__header').on('click', function () {
    $(this).parents('.custom-select').toggleClass('open')
    $(this).next().slideToggle()
  })

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.custom-select')) {
      $('.custom-select__body').slideUp();
      $('.custom-select').removeClass('open')
    }
  })

  $('.custom-select__radio').on('click', function () {
    let value = $(this).val()
    $(this).parents('.custom-select__item').addClass('current').siblings().removeClass('current')
    $(this).parents('.custom-select').find('.custom-select__val').text(value)
    $(this).parents('.custom-select').addClass('filed').removeClass('open')
    $(this).parents('.custom-select').addClass('filed').removeClass('error')
    $(this).parents('.custom-select__body').slideToggle()
    // $(this).parents()
  })

  $('.select_next_month_arrow').on('click', function() {
    let custom_select_month = $('#months .custom-select__val').text();

    var custom_select_index_moth = $('#mCSB_3_container .custom-select__item').find('input[value="'+custom_select_month+'"]').attr('data-index');
    custom_select_index_moth++;
    if (custom_select_index_moth == 12) {
      custom_select_index_moth = 0;
    }

    $('#mCSB_3_container .custom-select__item').find('input[data-index="'+custom_select_index_moth+'"]').click();
    $('#months .custom-select__body').hide();
  });
})();


// animation
(function () {
  let bgItems = document.querySelectorAll('.hero__bg-item')
  function mainScreenBgAnimation() {
    let count = 0

    bgItems.forEach(el => {
      let index = el.getAttribute('data-index')
      el.style.zIndex = index
    })
    bgItems[count].classList.add('active')

    const heroBtns = document.querySelector('.hero__btns')

    heroBtns.addEventListener('mousemove', function (e) {
      const imgIndex = e.target.getAttribute('data-bg');
      if (imgIndex == 1) {
        bgItems.forEach(el => {
          el.classList.remove('active')
        })
        bgItems[imgIndex].classList.add('active')
      } else if (imgIndex == 2) {
        bgItems.forEach(el => {
          el.classList.remove('active')
        })
        bgItems[imgIndex].classList.add('active')
      }
    })
    heroBtns.addEventListener('mouseleave', function () {
      bgItems.forEach(el => {
        el.classList.remove('active')
      })
      bgItems[0].classList.add('active')
    })
  }
  if (bgItems.length) {
    mainScreenBgAnimation();
  }
})();


// 100vh height
(function () {
  const setHeight = (el) => {
    const paddingHeader = parseFloat($('.header').css('paddingTop')) + parseFloat($('.header').css('paddingBottom'))
    const headerHeight = $('.header').height() + paddingHeader
    $(el).css({
      'height': `calc(100vh - ${headerHeight}px)`
    })
  }
  setHeight('.100vh')
  $(window).on('resize', function () {
    setHeight('.100vh')
  })
})();

// video-popup
$(document).ready(function () {
  try {
    $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
      type: 'iframe',
      mainClass: 'mfp-fade',
      removalDelay: 160,
      preloader: false,

      fixedContentPos: false
    });
  } catch (e) {

  }
});

$('.mfp-close').innerText = '';

$(document).ready(function () {
    $(".tab-content").find(':input').on('change', function() {
      setTimeout(function() {
        showFormCustomer();
        setTabGreenColor();
      }, 1000);
    });

    $('.btn-submit-new-order').on('click', function () {
      showFormCustomer();
      setTabGreenColor();
      setTatErrorColor();
    });

    function setTabGreenColor() {
      $('.tab-pane').each(function(index) {
        var countFieldTab = $('.tab-pane').eq(index).find('input:text').filter(function() { return $(this).val() == ""; }).length;

        $('.nav-link').eq(index).removeClass('errorTouristTab');
        if (countFieldTab == 0) {
          $('.nav-link').eq(index).addClass('greenTouristTab');
        } else {
          $('.nav-link').eq(index).removeClass('greenTouristTab');
        }
      });
    }

    function setTatErrorColor() {
      $('.tab-pane').each(function(index) {
        var countFieldTab = $('.tab-pane').eq(index).find('input:text').filter(function() { return $(this).val() == ""; }).length;
        var hasError = $('.tab-pane').eq(index).find('.has-error').length;

        if (countFieldTab != 0 || hasError != 0) {
          $('.nav-link').eq(index).addClass('errorTouristTab');
        } else {
          $('.nav-link').eq(index).removeClass('errorTouristTab');
        }
      });
    }

    function showFormCustomer() {
      var countField = $(".tab-content").find('input:text').filter(function() { return $(this).val() == ""; }).length;
      if (countField == 0) {
        $('.form_basket_customer').css('display', 'flex');
      } else {
        $('.form_basket_customer').css('display', 'none');
      }
    }

    $('.delete_tourist').on('click', function() {
      let obj = this;
      $.ajax({url: "/basket/remove-tourist/", success: function(result){
          if (result['status']) {
            let block = $(obj).siblings('.nav-link').attr('href');
            let key = $(obj).siblings('.nav-link').attr('data-key');
            $(obj).closest('.nav-item').remove();
            $(block).remove();
            $('.tab-hidden-block-'+key).remove();
            $('.nav-tabs').find('.nav-link').eq(0).click();
          }
      }, obj});
    });

    $('.package_items__link').on('click', function() {
      let key = $(this).attr('data-key');
      $('.wrapper_blur').removeClass('tour-popup__hide');
      $('.tour-popup-' + key).removeClass('tour-popup__hide');
    });

    $('.popup__close').on('click', function() {
      let key = $(this).attr('data-key');
      $('.wrapper_blur').addClass('tour-popup__hide');
      $('.tour-popup-' + key).addClass('tour-popup__hide');
    });

    $('.modal-open-btn').on('click', function() {
      let key = $(this).attr('data-key');
      if ($('.modal-window__' + key).hasClass('active')) {
        $('.modal-window__' + key).removeClass('active');
        $('.' + key + '__btn-close').removeClass('active');
        $('.' + key + '__btn-open').addClass('active');
      } else {
        $('.modal-window__' + key).addClass('active');
        $('.' + key + '__btn-close').addClass('active');
        $('.' + key + '__btn-open').removeClass('active');
      }
    });

    $('.reviews-btn').on('click', function() {
      let key = $(this).attr('data-key');
      $('.modal-window__' + key).addClass('active');
    });

    $('.modal-window__messenger-btn').on('click', function() {
      $(this).find('.sk-chase').show();
      let department_id = $(this).data('department_id');
      uploadChat(department_id, true);
    });

    function uploadChat(department_id, setStatusActive = false) {
      $.ajax({
        url: '/messenger/index/',
        data: {
          department_id: department_id,
          setStatusActive: setStatusActive
        },
        method: 'post'
      }).done(function (response) {
        $('.modal-window__messenger-btn-send').attr('data-department_id', department_id);

        $('.modal-window__messenger-message-wrapper').html('');
        $(response.chatMessages).each(function(index, value) {
          if (value.creator_id === response.manager_id) {
            $('.modal-window__messenger-message-wrapper').append(`
              <div class="modal-window__messenger-message has_manager">${value.message}</div>
            `);
          } else {
            $('.modal-window__messenger-message-wrapper').append(`
              <div class="modal-window__messenger-message">${value.message}</div>
            `);
          }
        });

        if (response.status == 2) {
          $('.modal-window__messenger-buttons--blur, .modal-window__messenger-buttons').addClass('active');
          $('.modal-window__messenger-btn-send').attr('data-department_id', '');
        } else {
          $('.modal-window__messenger-buttons--blur, .modal-window__messenger-buttons, .modal-window__messenger-btn').removeClass('active');
        }

        $('.modal-window__messenger-btn').find('.sk-chase').hide();

        scrollDownChat();
      });
    }

    function scrollDownChat()
    {
      let div = $(".modal-window__messenger-message-wrapper");
      div.scrollTop(div.prop('scrollHeight'));
    }

    setInterval(function() {
      let department_id = $('.modal-window__messenger-btn-send').attr('data-department_id');

      if ($.trim(department_id) === '') {
        return false;
      }

      uploadChat(department_id);
    }, 5000);

    $('.modal-window__messenger-header-show-menu').on('click', function() {
      $('.modal-window__messenger-buttons--blur, .modal-window__messenger-buttons').addClass('active');
      $('.modal-window__messenger-btn-send').attr('data-department_id', '');
    });

    $('.modal-window__close').on('click', function() {
      let key = $(this).attr('data-key');
      $('.modal-window__' + key).removeClass('active');
    });

    if ($('div').hasClass('popup_auth_user')) {
      $('.basket-form').on('submit', function(e) {
        $.ajax({
          type: "POST",
          data: {
            email: $('#ordercustomer-email').val()
          },
          url: '/basket/has-user/',
          success: function(data) {
            if (data == '1') {
              $('.blur_popup_auth_user').show();
              $('.popup_auth_user').show();
            } else {
              $('.popup_has_guest').attr('data-user', 'false');
            }
          }
        });

        if ($('.popup_has_guest').attr('data-user') == 'true') {
          e.preventDefault();
          return false;
        }
      });
    }

    $('.select-currency input').on('click', function() {
      $.ajax({
        type: "POST",
        data: {
          currency: $(this).val()
        },
        url: '/site/set-currency/',
        success: function() {
          window.location.reload();
        }
      });
    });

    $('.tour-card-hotel').on('click', function() {
      let link = $(this).data('link');

      $('.card-hotel-backgroud-swiper-zoom').show();
      $('.card-hotel-swiper-zoom-' + link).show();
    });

    $('.dialog-close-button').on('click', function() {
      let link = $(this).data('link');
      $('.card-hotel-backgroud-swiper-zoom').hide();
      $('.card-hotel-swiper-zoom').hide();
    });

    // $('.partners__wrapper').slick({
    //   infinite: true,
    //   autoplay: true,
    //   autoplaySpeed: 0,
    //   arrows: false,
    //   easing: 'linear',
    //   cssEase: 'linear',
    //   waitForAnimate: false,
    //   speed: 30000,
    //   centerMode: true,
    //   edgeFriction: 0,
    //   pauseOnFocus: false,
    //   pauseOnHover: false,
    //   pauseOnDotsHover: false,
    //   autoSlidesToShow: true,
    //   variableWidth: true,
    // });

    $('.header__actualdate').on('click', function(e) {
      e.preventDefault();
      $('.actualdate').css('right', 0);
      $('html, body').css('overflow', 'hidden');
    });

    $('.actualdate__close').on('click', function(e) {
      e.preventDefault();
      $('.actualdate').css('right', '-310px');
      $('html, body').css('overflowY', 'auto');
    });

    $('.modal-window__messenger-field').on('click', function() {
      setPlaceholder('modal-window__messenger-field', 'click');
    });

  $('.modal-window__messenger-field').keypress(function(event){

    var keycode = (event.keyCode ? event.keyCode : event.which);
    if(keycode == '13' && !event.shiftKey){
      $('.modal-window__messenger-btn-send').click();
    }
    event.stopPropagation();
  });

  $('.modal-window__messenger-field').on('blur', function() {
      setPlaceholder('modal-window__messenger-field', 'clear');
    });

    function setPlaceholder(className, eventName) {
      let message = $('.' + className).text();
      let placeholder = $('.' + className).data('placeholder');

      if (message === placeholder && eventName === 'click') {
        $('.' + className).text('');
      }

      if (message === '' && eventName === 'clear') {
        $('.' + className).text(placeholder);
      }
    }

    $('.modal-window__messenger-btn-send').on('click', function() {
      let department_id = $('.modal-window__messenger-btn-send').attr('data-department_id');
      let message = $('.modal-window__messenger-field').text();

      $.ajax({
        url: '/messenger/send-message/',
        data: {
          department_id: department_id,
          message: message
        },
        method: 'post'
      }).done(function () {
        $('.modal-window__messenger-field').text('');
        setPlaceholder('modal-window__messenger-field', 'clear');

        $('.modal-window__messenger-message-wrapper').append(`
            <div class="modal-window__messenger-message">${message}</div>
        `);

        scrollDownChat();
      });
    });
});