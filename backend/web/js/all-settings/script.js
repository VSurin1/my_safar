$(document).ready(function () {
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    $(document).on('change', '.unique-tabs-content form input, .unique-tabs-content form select, .unique-tabs-content form textarea', debounce(function() {
        var form = $(this).closest('form')[0];
        var changedElementSpanSuccess = $(this).closest('.form-group').find('.help-block');
        var formData = new FormData(form);

        $.ajax({
            url: form.action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function() {
                setTimeout(function() {
                    changedElementSpanSuccess.text('Сохранено');
                }, 200);
            },
        });
    }, 1500));

    $(document).on('shown.bs.tab', '.unique-tab', function (e) {
        var target = $(e.target).attr('href');
        var url = '';

        $('#loading-indicator').show();

        switch(target) {
            case '#home':
                url = '/all-settings/load-content?type=home';
                break;
            case '#about-us':
                url = '/all-settings/load-content?type=about-us';
                break;
            case '#agent':
                url = '/all-settings/load-content?type=agent';
                break;
            case '#installment':
                url = '/all-settings/load-content?type=installment';
                break;
            case '#offerta':
                url = '/all-settings/load-content?type=offerta';
                break;
            case '#privacy-policy':
                url = '/all-settings/load-content?type=privacy-policy';
                break;
            case '#rules-using-site':
                url = '/all-settings/load-content?type=rules-using-site';
                break;
            case '#partnership-agreement':
                url = '/all-settings/load-content?type=partnership-agreement';
                break;
            case '#ticket-registration':
                url = '/all-settings/load-content?type=ticket-registration';
                break;
            case '#payment-procedure':
                url = '/all-settings/load-content?type=payment-procedure';
                break;
            case '#header':
                url = '/all-settings/load-content?type=header';
                break;
            case '#footer':
                url = '/all-settings/load-content?type=footer';
                break;
        }

        $('[id$="-content"]').each(function() {
            if ($(this).attr('id') !== target.substring(1) + '-content') {
                $(this).empty();
            }
        });

        if ($(target + '-content').is(':empty')) {
            $.ajax({
                url: url,
                success: function (data) {
                    $(target + '-content').html(data);
                    $('#loading-indicator').hide();
                }
            });
        }
    });

    $(document).on('submit', '#pages-content', function(e) {
        $('#loading-indicator').show();
        e.preventDefault();

        var formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                $('#loading-indicator').hide();
                if (data.success) {
                    showFlashMessage('success', data.message);
                } else {
                    showFlashMessage('danger', data.message);
                }
            }
        });
    });

    //Таб слайдера
    $(document).on('click', '.nav-link.slider', function() {
        $('#loading-indicator').show();

        $.ajax({
            url: '/all-settings/manage-sliders',
            success: function(data) {
                $('.content-news').html('');
                $('.content-contacts').html('');
                $('.content-faq').html('');
                $('.content-seo').html('');
                $('.content-api').html('');
                $('.content-slider').html(data);
                $('#loading-indicator').hide();
            },
            error: function() {
                console.log('An error occurred while saving the data');
            }
        });
    });

    $(document).on('submit', '#slider-form', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: '/all-settings/manage-sliders',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data.success) {
                    showFlashMessage('success', data.message);
                } else {
                    showFlashMessage('danger', data.message);
                }
            },
            error: function() {
                console.log('An error occurred while saving the data');
            }
        });
    });

    //Таб новостей
    $(document).ready(function() {
        $(document).on('click', '#custom-tabs-three-news-tab', function(e) {
            e.preventDefault();
            $('#loading-indicator').show();
            loadNewsContent();
        });

        function loadNewsContent() {
            $.ajax({
                url: '/all-settings/news-content',
                type: 'GET',
                success: function(data) {
                    $('.content-contacts').html('');
                    $('.content-faq').html('');
                    $('.content-slider').html('');
                    $('.content-seo').html('');
                    $('.content-api').html('');
                    $('.content-news').html(data);
                    $('#loading-indicator').hide();
                },
            });
        }

        $('.content-news').on('click', '.news-create-btn', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            $.ajax({
                url: '/all-settings/news-create?type=1',
                type: 'GET',
                success: function(data) {
                    $('.content-news').html(data);
                    $('#loading-indicator').hide();
                }
            });
        });

        $('.content-news').on('click', '.update-news', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var id = $(this).data('id');
            $.ajax({
                url: '/all-settings/news-update?id=' + id,
                type: 'GET',
                success: function(data) {
                    $('.content-news').html(data);
                    $('#loading-indicator').hide();
                }
            });
        });

        $('.content-news').on('click', '.delete-news', function(e) {
            e.preventDefault();
            var $this = $(this);

            var confirmationMessage = 'Вы действительно хотите удалить этот элемент?';
            yii.confirm(confirmationMessage, function() {

                var id = $this.data('id');
                $.ajax({
                    url: '/all-settings/news-delete?id=' + id,
                    type: 'POST',
                    success: function(data) {
                        $('.content-news').html(data);
                    }
                });
            });
        });

        $('.content-news').on('beforeSubmit', '#news-form', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var form = $(this);

            var formData = new FormData(this);
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                    loadNewsContent();
                }
            });
            return false;
        });
    });

    //Таб вопросы-ответы
    $(document).ready(function() {
        $(document).on('click', '#custom-tabs-three-question-answer-tab', function(e) {
            e.preventDefault();
            $('#loading-indicator').show();
            loadFaqContent();
        });

        function loadFaqContent() {
            $.ajax({
                url: '/all-settings/faq-content',
                type: 'GET',
                success: function(data) {
                    $('.content-news').html('');
                    $('.content-contacts').html('');
                    $('.content-slider').html('');
                    $('.content-seo').html('');
                    $('.content-api').html('');
                    $('.content-faq').html(data);
                    $('#loading-indicator').hide();
                },
            });
        }

        $('.content-faq').on('click', '.faq-create-btn', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            $.ajax({
                url: '/all-settings/create-faq?type=1',
                type: 'GET',
                success: function(data) {
                    $('.content-faq').html(data);
                    $('#loading-indicator').hide();
                }
            });
        });

        $('.content-faq').on('click', '.update-faq', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var id = $(this).data('id');
            $.ajax({
                url: '/all-settings/update-faq?id=' + id,
                type: 'GET',
                success: function(data) {
                    $('.content-faq').html(data);
                    $('#loading-indicator').hide();
                }
            });
        });

        $('.content-faq').on('click', '.delete-faq', function(e) {
            e.preventDefault();
            var $this = $(this);

            var confirmationMessage = 'Вы действительно хотите удалить этот элемент?';
            yii.confirm(confirmationMessage, function() {

                var id = $this.data('id');
                $.ajax({
                    url: '/all-settings/delete-faq?id=' + id,
                    type: 'POST',
                    success: function(data) {
                        $('.content-faq').html(data);
                    }
                });
            });
        });

        $('.content-faq').on('beforeSubmit', '#faq-form', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function() {
                    loadFaqContent();
                }
            });
            return false;
        });
    });

    //Таб контактов
    $(document).ready(function() {
        $(document).on('click', '#custom-tabs-three-contacts-tab', function(e) {
            e.preventDefault();
            $('#loading-indicator').show();
            loadContactsContent();
        });

        function loadContactsContent() {
            $.ajax({
                url: '/all-settings/contacts-content',
                type: 'GET',
                success: function(data) {
                    $('.content-news').html('');
                    $('.content-faq').html('');
                    $('.content-slider').html('');
                    $('.content-seo').html('');
                    $('.content-api').html('');
                    $('.content-contacts').html(data);
                    $('#loading-indicator').hide();
                },
            });
        }

        $('.content-contacts').on('click', '.contacts-create-btn', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();

            $.ajax({
                url: '/all-settings/contacts-create',
                type: 'GET',
                success: function(data) {
                    $('.content-contacts').html(data);
                    $('#loading-indicator').hide();
                }
            });
        });

        $('.content-contacts').on('click', '.update-contact', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var id = $(this).data('id');
            $.ajax({
                url: '/all-settings/contacts-update?id=' + id,
                type: 'GET',
                success: function(data) {
                    $('.content-contacts').html(data);
                    $('#loading-indicator').hide();
                }
            });
        });

        $('.content-contacts').on('click', '.delete-contact', function(e) {
            e.preventDefault();
            var $this = $(this);

            var confirmationMessage = 'Вы действительно хотите удалить этот элемент?';
            yii.confirm(confirmationMessage, function() {
                var id = $this.data('id');
                $.ajax({
                    url: '/all-settings/contacts-delete?id=' + id,
                    type: 'POST',
                    success: function(data) {
                        $('.content-contacts').html(data);
                    }
                });
            });
        });

        $('.content-contacts').on('beforeSubmit', '#contacts-form', function(e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var form = $(this);

            var formData = new FormData(this);
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                    loadContactsContent();
                }
            });
            return false;
        });
    });

    //Таб сео
    $(document).ready(function() {
        $(document).on('click', '#custom-tabs-three-seo-tab', function (e) {
            e.preventDefault();
            $('#loading-indicator').show();
            loadSeoPage();
        });

        function loadSeoPage() {
            $.ajax({
                url: '/all-settings/seo-content',
                type: 'GET',
                success: function (data) {
                    $('.content-contacts').html('');
                    $('.content-faq').html('');
                    $('.content-slider').html('');
                    $('.content-news').html('');
                    $('.content-seo').html(data);
                    $('.content-api').html('');
                    $('#loading-indicator').hide();
                },
            });
        }

        $(document).on('click', '.load-edit-seo-page-form-btn', function () {
            var page = $(this).data('type');
            $('body').find('.load-edit-seo-page-form-btn').removeClass('active');
            $('body').find('.load-favicon-page-form-btn').removeClass('active');
            $(this).addClass('active');
            $('#loading-indicator').show();
            loadForm(page);
        });

        function loadForm(page) {
            $.ajax({
                url: '/all-settings/edit-seo-content',
                type: 'GET',
                data: {page: page},
                success: function (response) {
                    $('#seo-form-container').html(response);
                    $('#loading-indicator').hide();
                },
            });
        }

        $(document).on('beforeSubmit', '#seo-form', function (e) {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                type: 'post',
                data: form.serialize(),
                success: function (data) {
                    if (data.success) {
                        showFlashMessage('success', data.message);
                    } else {
                        showFlashMessage('danger', data.message);
                    }
                },
            });
            return false;
        });

        $(document).on('click', '.load-favicon-page-form-btn', function () {
            $('body').find('.load-edit-seo-page-form-btn').removeClass('active');
            $('body').find('.load-favicon-page-form-btn').removeClass('active');
            $(this).addClass('active');
            $('#loading-indicator').show();
            loadFormFavicon();
        });

        function loadFormFavicon() {
            $.ajax({
                url: '/all-settings/edit-favicon-page',
                type: 'GET',
                success: function (response) {
                    $('#seo-form-container').html(response);
                    $('#loading-indicator').hide();
                },
            });
        }

        $(document).on('beforeSubmit', '#favicon-form', function (e) {
            $('#loading-indicator').show();
            e.preventDefault();
            var form = $(this);

            var formData = new FormData(this);
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#loading-indicator').hide();
                    if (data.success) {
                        showFlashMessage('success', data.message);
                    } else {
                        showFlashMessage('danger', data.message);
                    }
                }
            });
            return false;
        });
    });

    //Таб сео
    $(document).ready(function() {
        $(document).on('click', '#custom-tabs-three-api-tab', function (e) {
            e.preventDefault();
            $('#loading-indicator').show();
            loadApiPage();
        });

        function loadApiPage() {
            $.ajax({
                url: '/all-settings/api-content',
                type: 'GET',
                success: function (data) {
                    $('.content-contacts').html('');
                    $('.content-faq').html('');
                    $('.content-slider').html('');
                    $('.content-news').html('');
                    $('.content-seo').html('');
                    $('.content-api').html(data);
                    $('#loading-indicator').hide();
                },
            });
        }
    });

    //Таб стилей
    $(document).ready(function() {
        $(document).on('click', '#custom-tabs-three-styles-tab', function (e) {
            e.preventDefault();
            $('#loading-indicator').show();
            loadStylesPage();
        });

        function loadStylesPage() {
            $.ajax({
                url: '/all-settings/styles-content',
                type: 'GET',
                success: function (data) {
                    $('.content-contacts').html('');
                    $('.content-faq').html('');
                    $('.content-slider').html('');
                    $('.content-news').html('');
                    $('.content-seo').html('');
                    $('.content-api').html('');
                    $('.content-styles').html(data);
                    $('#loading-indicator').hide();
                },
            });
        }
    });

    //Модули
    $(document).ready(function() {
        function loadModuleContent(tabId, url) {
            $.ajax({
                url: url,
                method: 'GET',
                success: function(data) {
                    $('.modules-content ' + tabId + ' .module-content').html(data);
                    $('#loading-indicator').hide();
                },
                error: function() {
                    $(tabId).html('<p>Невозможно загрузить страницу модуля.</p>');
                }
            });
        }

        $('.module-link').on('click', function (e) {
            e.preventDefault();
            $('#loading-indicator').show();

            var targetTab = $(this).attr('href');
            var url = '';

            $('.modules-content .module-content').html('');

            switch (targetTab) {
                case '#installment-plan':
                    url = '/all-settings/module-installment';
                    break;
                case '#translations':
                    url = '/all-settings/module-translation';
                    break;
                case '#newsletter':
                    url = '/all-settings/module-news-letter';
                    break;
                case '#currencies':
                    url = '/all-settings/module-currency';
                    break;
                case '#button-social':
                    url = '/all-settings/module-social-buttons';
                    break;
                case '#online-paymant':
                    url = '/all-settings/module-online-payment';
                    break;
                case '#additional-services':
                    url = '/all-settings/module-additional-services';
                    break;
                case '#blog':
                    url = '/all-settings/module-blog';
                    break;
                case '#bonus':
                    url = '/all-settings/module-bonus';
                    break;
                case '#weather':
                    url = '/all-settings/module-weather';
                    break;
            }

            loadModuleContent(targetTab, url);
            $(this).tab('show');
        });

        $(document).on('change', '.toggle-module-radio-btn', function (e) {
            var form = $(this).closest('form');
            var currentBlockContent = $(this).closest('.module-content');
            $.ajax({
                url: form.attr('action'),
                type: 'post',
                data: form.serialize(),
                success: function (response) {
                    $(currentBlockContent).html(response);
                },
                error: function () {
                    alert('Произойшла ошибка, повторите позже.');
                }
            });
        });

        var activeTab = $('.nav-item.active .module-link').attr('href');
        var activeUrl = '/all-settings/module-installment';
        loadModuleContent(activeTab, activeUrl);
    });

    function showFlashMessage(type, message) {
        var flashMessage = $('<div class="alert alert-' + type + '" role="alert">' + message + '</div>');
        $('#flash-message').html(flashMessage).fadeIn('slow');

        setTimeout(function () {
            flashMessage.fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }
});