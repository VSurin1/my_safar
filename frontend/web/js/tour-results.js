"use strict";

function TourResults(updateInterval) {
    this.updateInterval = typeof updateInterval !== 'undefined' ?  updateInterval : 5000;
    this.resultsCount = 0;
    this.searchCount = 0;
    this.resultsUrl = '/tour/update-tour-results/';
    this.hotelInfoUrl = '/tour/get-hotel-information/';
    this.isProcessedSelector = '#tourform-isprocessed';
    this.requestIdSelector = '#tourform-requestid';
    this.scenarioSelector = '#tourform-scenario';
    this.currentResultsCountSelector = '.summary-end';
    this.updatedResultsCountSelector = '[name=resultsCount]';
    this.updatedPageCountSelector = '[name=pageCount]';
    this.updatedIsProcessedSelector = '[name=isProcessed]';
    this.loadmoreScriptUrl = '/js/loadmore.js';
    this.loadmoreSelector = '#tour-load-more';
    this.resultsWrapperSelector = '.results-wrapper';
    this.resultsWrapperItemSelector = '.results-wrapper-list-item__inner';
    this.spinnerSelector = '.loadingio-spinner-spinner';
    this.hotelFullDescSelector = '.hotel-full-desc';
    this.hotelShortDescSelector = '.hotel-short-desc';
    this.tourDialogSelector = '#tourDialog';
    this.pageParam = 'page';
    this.indicator = '#tour-list-view-loader';
    this.tourInfoSelector = '.nv-f-s a';
    this.resultsWrapperItemToggleSelector = '.results-wrapper-list-item__inner_toggle';
    this.timer = -1;
    this.dialogWidth = 480;
    this.dialogHeight = 320;
    this.maxSearchCount = 20;
    this.init();
}

TourResults.prototype = {
    constructor: TourResults,
    init: function () {
        this.initLoadmore();
        this.initEventListeners();
        this.update();
        this.timer = setInterval(
            (function(self) {
                return function() {
                    self.update();
                }
        })(this)
        , this.updateInterval);
    },
    update : function () {
        var self = this;

        if (!$(self.requestIdSelector).val()) {
            self.stop();
            return;
        }

        if (!$(this.isProcessedSelector).val()) {
            $.ajax({
                    url: this.resultsUrl,
                    data: {
                        requestId: $(self.requestIdSelector).val(),
                        scenario: $(self.scenarioSelector).val(),
                        count: $(self.currentResultsCountSelector).length > 0
                                ? $(self.currentResultsCountSelector).text()
                                : -1
                    }
                }
            )
            .done(function (data) {
                self.onLoad(data);
            });
        } else {
            self.stop();
        }

        this.searchCount++;

        if (this.searchCount > this.maxSearchCount) {
            self.stop();
        }
    },
    onLoad : function (data) {
        var resultsCount = parseInt($(data).find(this.updatedResultsCountSelector).val());
        if (this.resultsCount != resultsCount) {
            this.resultsCount = resultsCount;

            this.updateHtml(data);

            var pageCount = $(data).find(this.updatedPageCountSelector).val();

            this.reinitLoadmore(pageCount);
        }

        if ($(data).find(this.updatedIsProcessedSelector).val()) {
            this.stop();
        }
    },
    updateHtml : function (data) {
        $(this.resultsWrapperSelector).html(
            $(data).find(this.resultsWrapperSelector).html()
        );
    },
    initLoadmore: function(pageCount) {
        var pageCount = $(document).find(this.updatedPageCountSelector).val();
        this.reinitLoadmore(pageCount);
    },
    reinitLoadmore: function(pageCount) {
        var self = this;
        if ($.fn.loadmore == undefined) {
            $.getScript(this.loadmoreScriptUrl, function () {
                self.loadmore(pageCount);
            });
        } else {
            self.loadmore(pageCount);
        }
    },
    loadmore : function (pageCount) {
        $(this.loadmoreSelector).loadmore({
            'pageCount': pageCount,
            'pageParam': this.pageParam,
            'indicator': this.indicator
        });
    },
    stop: function() {
        clearInterval(this.timer);
        $(this.spinnerSelector).hide();
    },
    hotelInfo: function(self) {
        var itemToggle = $(self).parents(this.resultsWrapperItemSelector).siblings(this.resultsWrapperItemToggleSelector);

        if (itemToggle.text().trim() === '') {
            var item = $(self).parents(this.resultsWrapperItemSelector);
            var hotelId = item.data('hotelid');
            var tourId = item.data('tourid');
            $.ajax({
                    url: this.hotelInfoUrl,
                    data: {
                        id: hotelId,
                        tourId: tourId
                    }
                }
            )
            .done(function (data) {
                itemToggle.html(data);
                itemToggle.toggle();
            });
        } else {
            itemToggle.toggle();
        }

        return false;
    },
    initEventListeners: function() {
        var self = this;
        $(document).on('click', this.hotelFullDescSelector, function() {
            $(self.tourDialogSelector).dialog({
                modal: true,
                width: self.dialogWidth,
                height: self.dialogHeight,
                title: $(this).data('name')
            });
            var html = $(this).parent().find(self.hotelShortDescSelector);
            html.find('iframe').removeAttr('style');
            $(self.tourDialogSelector).html(html.html());
            $(self.tourDialogSelector).dialog('open');
        });
        $(document).on('click', this.tourInfoSelector, function() {
            self.hotelInfo(this);
        });
    }
}

$(document).ready(function () {
    new TourResults();
});

