$(function () {
    "use strict";
    var e = {
        series: [{
            name: "Количество продаж",
            data: statisticCountSalesMonth
        }, {
            name: "Заработано",
            data: statisticAmountAllMonth
        }, {
            name: "Ожидают оплаты",
            data: statisticCountTourWaitPaymentAllMonth
        }],
        chart: {
            foreColor: "#9ba7b2",
            type: "bar",
            height: 300,
            toolbar: {
                show: !1
            }
        },
        plotOptions: {
            bar: {
                horizontal: !1,
                columnWidth: "55%",
                endingShape: "rounded"
            }
        },
        grid: {
            borderColor: 'rgba(255, 255, 255, 0.12)',
            show: true,
        },
        dataLabels: {
            enabled: !1
        },
        stroke: {
            show: !0,
            width: 2,
            colors: ["transparent"]
        },
        colors: ["#2474bf", "#3fa242", "#ecc44c"],
        xaxis: {
            categories: ["Январь", "Февраль", "Март", "Апрель", "Май", "Июнь", "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь"]
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            theme: "dark",
            y: {
                formatter: function (e) {
                    return "" + e + " "
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#chart-statistic-years"), e).render();
    e = {
        series: [{
            name: "Туров",
            data: statisticDataCountCarts
        }],
        chart: {
            foreColor: "rgba(255, 255, 255, 0.50)",
            type: "bar",
            height: 390,
            toolbar: {
                show: !1
            },
            zoom: {
                enabled: !1
            },
            dropShadow: {
                enabled: !1,
                top: 3,
                left: 10,
                blur: 3,
                opacity: .1,
                color: "#0d6efd"
            },
            sparkline: {
                enabled: !1
            }
        },
        plotOptions: {
            radialBar: {
                hollow: {
                    size: "70%"
                }
            },
            bar: {
                horizontal: !1,
                columnWidth: "35%",
                endingShape: "rounded"
            }
        },
        markers: {
            size: 0,
            colors: ["#fff"],
            strokeColors: "#fff",
            strokeWidth: 2,
            hover: {
                size: 7
            }
        },
        dataLabels: {
            enabled: !1
        },
        grid: {
            borderColor: 'rgba(255, 255, 255, 0.12)',
            show: true,
        },
        stroke: {
            show: !0,
            width: 3,
            curve: "smooth"
        },
        colors: ["#fff"],
        xaxis: {
            categories: ["Январь", "Февраль", "Март", "Апрель", "Май", "Июнь", "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь"]
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            theme: "dark",
            y: {
                formatter: function (e) {
                    return " " + e + ""
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#chart-statistic-cart"), e).render()
});