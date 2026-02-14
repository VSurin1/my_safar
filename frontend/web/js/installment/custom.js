// next prev
var divs = $('.show-section section');
var now = 0; // currently shown div
divs.hide().first().show(); // hide all divs except first

function next()
{
    divs.eq(now).hide();
    now = (now + 1 < divs.length) ? now + 1 : 0;
    divs.eq(now).show(); // show next
}

$(".prev").click(function() {
    divs.eq(now).hide();
    now = (now > 0) ? now - 1 : divs.length - 1;
    divs.eq(now).show(); // show previous
});

//change label name depending on currency
$( document ).ready(function() {
    $("#step1btn").on('click', function() {
        var somMessage = translations['Цена тура в COM'];
        var kztMessage = translations['Цена тура в KZT'];
        var uzsMessage = translations['Цена тура в UZS'];
        var rubMessage = translations['Цена тура в RUB'];
        var usdMessage = translations['Цена тура в USD'];
        var currency = localStorage.getItem('currentCurrency');
        var labelPriceTour = document.querySelector('.lablePriceTour');
    
        if (labelPriceTour) {
            if (currency == 'kgs') {
                labelPriceTour.innerHTML = somMessage;
            } else if (currency == 'kzt') {
                labelPriceTour.innerHTML = kztMessage;
            }  else if (currency == 'uzs') {
                labelPriceTour.innerHTML = uzsMessage;
            } else if (currency == 'rub') {
                labelPriceTour.innerHTML = rubMessage;
            } else {
                labelPriceTour.innerHTML = usdMessage;
            }
        }
    });
});


//add active class to radio button
$('.termInstallment').on('click', function() {
    $('.termInstallment').removeClass('active');
    $(this).addClass('active');
});

//Calculation of installment amount if no tour amount is available
$("#priceTour").on("change", function() {
    var radioButtons = document.querySelectorAll('.termInstallment');
    var currency = localStorage.getItem('currentCurrency');
    var inputTourPrice = document.getElementById("priceTour");
    var tourPrice = parseFloat(inputTourPrice.value);
    var inputSumInstallment = document.getElementById('sumInstallment');
    var labelInstallment = document.querySelector('.labelInstallment');
    var inputHiddenSumInstallment = document.querySelector('.sum-installment-hidden');
    var inputHiddenPriceTour = document.querySelector('.price-tour-hidden');
    let currentCurrencyKGS = document.querySelector('.current__currency-kgs').textContent;
    let currentCurrencyRUB = document.querySelector('.current__currency-rub').textContent;
    let currentCurrencyKZT = document.querySelector('.current__currency-kzt').textContent;
    let currentCurrencyUZS = document.querySelector('.current__currency-uzs').textContent;

    let translateInstallmentSum = translations['Сумма рассрочки за'];
    let translateInstallmentMonths = translations['месяцев'];

    var installmentAddPrice = parseInt(settingsInstallment['installment_fix_price']);

    var firstFinancingPeriod = parseInt(settingsInstallment['first_financing_period']);
    var secondFinancingPeriod = parseInt(settingsInstallment['second_financing_period']);
    var thirdFinancingPeriod = parseInt(settingsInstallment['third_financing_period']);

    var firstFinancingPeriodForPercentage = parseInt(settingsInstallment['first_percentage']) / 100;
    var secondFinancingPeriodForPercentage = parseInt(settingsInstallment['second_percentage']) / 100;
    var thirdFinancingPeriodForPercentage = parseInt(settingsInstallment['third_percentage']) / 100;

    if (currency == 'kgs') {
        radioButtons.forEach((radioButton) => {
            var activeRadioButton = radioButton.classList.contains("active");
        
            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period'] && activeRadioButton == true) {
                    tourPrice += installmentAddPrice * currentCurrencyKGS;
                    let f1 = tourPrice + (tourPrice * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(tourPrice);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period'] && activeRadioButton == true) {
                    tourPrice += installmentAddPrice * currentCurrencyKGS;
                    let f1 = tourPrice + (tourPrice * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(tourPrice);
                }
          
                else if (radioButton.value === settingsInstallment['third_financing_period'] && activeRadioButton == true) {
                    tourPrice += installmentAddPrice * currentCurrencyKGS;
                    let f1 = tourPrice + (tourPrice * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(tourPrice);
                }
            }
        
            calculate();
        });
    } else if (currency == 'kzt') {
        radioButtons.forEach((radioButton) => {
            var activeRadioButton = radioButton.classList.contains("active");

            const somToCurrencyRate = (tourPrice / currentCurrencyKZT) * currentCurrencyKGS; 
            var inputValueInCurrency = somToCurrencyRate;
        
            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
          
                  else if (radioButton.value === settingsInstallment['third_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
            }
        
            calculate();
        });
    }  else if (currency == 'uzs') {
        radioButtons.forEach((radioButton) => {
            var activeRadioButton = radioButton.classList.contains("active");

            const sumToCurrencyRate = (tourPrice / currentCurrencyUZS) * currentCurrencyKGS;
            var inputValueInCurrency = sumToCurrencyRate;

            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }

                else if (radioButton.value === settingsInstallment['second_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }

                  else if (radioButton.value === settingsInstallment['third_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
            }

            calculate();
        });
    } else if (currency == 'rub') {
        radioButtons.forEach((radioButton) => {
            var activeRadioButton = radioButton.classList.contains("active");

            const rubToCurrencyRate = (tourPrice / currentCurrencyRUB) * currentCurrencyKGS;
            var inputValueInCurrency = rubToCurrencyRate;

            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
          
                  else if (radioButton.value === settingsInstallment['third_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
            }
        
            calculate();
        });
    } else {
        radioButtons.forEach((radioButton) => {
            var activeRadioButton = radioButton.classList.contains("active");

            const dollarToCurrencyRate = currentCurrencyKGS;
            var inputValueInCurrency = tourPrice * dollarToCurrencyRate;
        
            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
          
                  else if (radioButton.value === settingsInstallment['third_financing_period'] && activeRadioButton == true) {
                    inputValueInCurrency += installmentAddPrice * currentCurrencyKGS;
                    let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                    inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                    inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                  }
            }
        
            calculate();
        });	
    }
});

//Calculation of installment amount, if there is a tour amount
var radioButtons = document.querySelectorAll('.step1_radio input[type="radio"]');
var nextButton = document.getElementById('step1btn');

radioButtons.forEach(function(radioButton) {
    radioButton.addEventListener('click', function() {
        nextButton.removeAttribute('disabled');
        var inputSumInstallment = document.getElementById('sumInstallment');
        var labelInstallment = document.querySelector('.labelInstallment');
        var currency = localStorage.getItem('currentCurrency');
        var params = new window.URLSearchParams(window.location.search);
        if (params.get('tourPrice')) {
            var tourPrice = params.get('tourPrice');
            var tourPrice = parseFloat(tourPrice.replace(/[^\d.,]/g, '').replace(',', '.'));
        }
        var inputHiddenSumInstallment = document.querySelector('.sum-installment-hidden');
        var inputHiddenPriceTour = document.querySelector('.price-tour-hidden');
        let currentCurrencyKGS = document.querySelector('.current__currency-kgs').textContent;
        let currentCurrencyRUB = document.querySelector('.current__currency-rub').textContent;
        let currentCurrencyKZT = document.querySelector('.current__currency-kzt').textContent;
        let currentCurrencyUZS = document.querySelector('.current__currency-uzs').textContent;

        let translateInstallmentSum = translations['Сумма рассрочки за'];
        let translateInstallmentMonths = translations['месяцев'];

        var installmentAddPrice = parseInt(settingsInstallment['installment_fix_price']);

        var firstFinancingPeriod = parseInt(settingsInstallment['first_financing_period']);
        var secondFinancingPeriod = parseInt(settingsInstallment['second_financing_period']);
        var thirdFinancingPeriod = parseInt(settingsInstallment['third_financing_period']);

        var firstFinancingPeriodForPercentage = parseInt(settingsInstallment['first_percentage']) / 100;
        var secondFinancingPeriodForPercentage = parseInt(settingsInstallment['second_percentage']) / 100;
        var thirdFinancingPeriodForPercentage = parseInt(settingsInstallment['third_percentage']) / 100;

        if (currency == 'kgs') {
            
            tourPrice = tourPrice + (installmentAddPrice * currentCurrencyKGS);
            
            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period']) {
                  let f1 = tourPrice + (tourPrice * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(tourPrice);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period']) {
                  let f1 = tourPrice + (tourPrice * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(tourPrice);
                }
        
                else if (radioButton.value === settingsInstallment['third_financing_period']) {
                  let f1 = tourPrice + (tourPrice * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(tourPrice);
                }
              }
        
              calculate();
        } else if (currency == 'kzt') {
            const somToCurrencyRate = (tourPrice / currentCurrencyKZT) * currentCurrencyKGS;
            const inputValueInCurrency = somToCurrencyRate + (installmentAddPrice * currentCurrencyKGS);

            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['third_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
              }
        
            calculate();
        }  else if (currency == 'uzs') {
            const sumToCurrencyRate = (tourPrice / currentCurrencyUZS) * currentCurrencyKGS;
            const inputValueInCurrency = sumToCurrencyRate + (installmentAddPrice * currentCurrencyKGS);

            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }

                else if (radioButton.value === settingsInstallment['second_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }

                else if (radioButton.value === settingsInstallment['third_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
              }

            calculate();
        } else if (currency == 'rub') {
            const rubToCurrencyRate = (tourPrice / currentCurrencyRUB) * currentCurrencyKGS;
            const inputValueInCurrency = rubToCurrencyRate + (installmentAddPrice * currentCurrencyKGS);

            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['third_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
              }
        
            calculate();	  
        } else {
            const dollarToCurrencyRate = currentCurrencyKGS;
            const inputValueInCurrency = (tourPrice * dollarToCurrencyRate) + (installmentAddPrice * currentCurrencyKGS);

            function calculate() {
                if (radioButton.value === settingsInstallment['first_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * firstFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + firstFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = firstFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / firstFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['second_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * secondFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + secondFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = secondFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / secondFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
        
                else if (radioButton.value === settingsInstallment['third_financing_period']) {
                  let f1 = inputValueInCurrency + (inputValueInCurrency * thirdFinancingPeriodForPercentage);
                    if (currentLang == 'en' || currentLang == 'ru') {
                        labelInstallment.innerHTML = translateInstallmentSum + ' ' + thirdFinancingPeriod + ' ' + translateInstallmentMonths;
                    } else {
                        labelInstallment.innerHTML = thirdFinancingPeriod + ' ' + translateInstallmentMonths + ' ' + translateInstallmentSum;
                    }
                  inputSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenSumInstallment.value = Math.round(f1 / thirdFinancingPeriod);
                  inputHiddenPriceTour.value = Math.round(inputValueInCurrency);
                }
              }
        
            calculate();	
        }
    });
});

//Data cleaning if a person returns to select an installment period
$('.prev').on('click', function() {
    var inputPriceTour = document.getElementById('priceTour');
    var inputSumInstallment = document.getElementById('sumInstallment');
    var labelInstallment = document.querySelector('.labelInstallment');
    var labelPriceTour = document.querySelector('.lablePriceTour');

    inputPriceTour.value = '';
    inputSumInstallment.value = '';
    labelInstallment.innerHTML = 'Сумма рассрочки';
    labelPriceTour.innerHTML = 'Цена тура';

});

$('#btnOffPersonalData').on('click', function() {
    $('#step2btn').prop('disabled', true);
});

$('#btnOnPersonalData').on('click', function() {
    $('#step2btn').prop('disabled', false);
});

// focus input
$(document).ready(function()
{
    $(".text_input input[type=text]").focus(function()
    {
        $(this).closest(".text_input").addClass('focused');
    })
    .blur(function()
    {
        $(this).closest(".text_input").removeClass('focused');
    })
})

$(document).ready(function()
{
    $(".text_input input[type=number]").focus(function()
    {
        $(this).closest(".text_input").addClass('focused');
    })
    .blur(function()
    {
        $(this).closest(".text_input").removeClass('focused');
    })
})

$(document).ready(function()
{
    $(".text_input input[type=email]").focus(function()
    {
        $(this).closest(".text_input").addClass('focused');
    })
    .blur(function()
    {
        $(this).closest(".text_input").removeClass('focused');
    })
})

$(document).ready(function()
{
    $(".package-custom-field input").focus(function()
    {
        $(this).closest(".package-custom-field").addClass('focused-text');
    })
    .blur(function()
    {
        $(this).closest(".package-custom-field").removeClass('focused-text');
    })
});

$(document).ready(function()
{
    $(".cc-number input").focus(function()
    {
        $(this).closest(".cc-number").addClass('focused-field');
    })
    .blur(function()
    {
        $(this).closest(".cc-number").removeClass('focused-field');
    })
});

$(document).ready(function()
{
    $(".exp-date input").focus(function()
    {
        $(this).closest(".exp-date").addClass('focused-field');
    })
    .blur(function()
    {
        $(this).closest(".exp-date").removeClass('focused-field');
    })
});


// change name when file is selected
$("#image").on('change', function(e){
    // alert("file is selected");
    var filename = e.target.files[0].name;
    $(".upload-area-inner label p").text(filename);
});

// disable on enter
$('form').on('keyup keypress', function(e) {
    var keyCode = e.keyCode || e.which;
    if (keyCode === 13) { 
      e.preventDefault();
      return false;
    }
  });
  
  

  // form validiation
var inputschecked = false;


function formvalidate(stepnumber)
{
  // check if the required fields are empty
  inputvalue = $("#step"+stepnumber+" :input").not("button").map(function()
  {
    if(this.value.length > 0)
    {
      $(this).removeClass('invalid');
      return true;

    }
    else
    {
      
      if($(this).prop('required'))
      {
        $(this).addClass('invalid');
        return false
      }
      else
      {
        return true;
      }
      
    }
  }).get();
  

  //console.log(inputvalue);

  inputschecked = inputvalue.every(Boolean);

 // console.log(inputschecked);
}


$(document).ready(function()
   {
        // check step1
        $("#step1btn").on('click', function()
        {
            formvalidate(1);
            
    
            if(inputschecked == false)
            {
                formvalidate(1);
            }
            else
            {
                next();
            }
        })
        // check step2
        $("#step2btn").on('click', function()
        {
            var email = $("#mail-email").val();

            //email validiation
            var re = /^\w+([-+.'][^\s]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/;
            var emailFormat = re.test(email);

            formvalidate(2);
            
    
            if(inputschecked == false)
            {
                formvalidate(2);
            }

            // check if email is valid
            else if(emailFormat == false)
            {
                // console.log("enter valid email address");
                (function (el) {
                    setTimeout(function () {
                        el.children().remove('.reveal');
                    }, 3000);
                }($('#error').append('<div class="reveal alert alert-danger">Enter Valid email address!</div>')));
                if(emailFormat == true)
                {
                  $("#mail-email").removeClass('invalid');
                }
                else
                {
                  $("#mail-email").addClass('invalid');
                }
            }
            else
            {
                next();
            }
        })
        // check step3
        $("#step3btn").on('click', function()
        {
            formvalidate(3);
            
    
            if(inputschecked == false)
            {
                formvalidate(3);
            }
            else
            {
                next();
            }
        })
        
        // check last step
       $("#sub").on('click' , function()
       {
            
            // //phone validiation
            // var phoneno = /^\d{11}$/;
            
            formvalidate(4);
            
    
            if(inputschecked == false)
            {
                formvalidate(4);
            }
            
            else
            {
                $("#sub").html("<img src='assets/images/loading.gif'>");
                // var attachment = {cv: $("#step3 input[type=file]").val()};
                // var dataString = $("#step1, #step2, #step3").serialize() + '&' + $.param(attachment);
                
                var dataString = new FormData(document.getElementById("steps"));


                // console.log(dataString);
                
                // send form to send.php
                $.ajax({
                         type: "POST",
                        url: "form handling/send.php",
                        data: dataString,
                          processData: false,
                         contentType: false,
                         success: function(data,status)
                         {

                            window.location = "thankyou.html";
                            
                         },
                         error: function(data, status)
                         {
                            $("#sub").html("failed!");
                         }
                      });
            }

        });
   });


   $("#cc-number").on('input',function()
   {
    var number = $("#cc-number").val();
    // visa
    var visa = new RegExp("^4");
    var discover = new RegExp("^6");
    var jcb = new RegExp("^35");
    var mastercard = new RegExp("^5");
    
    if (number.match(visa) != null)
    {
        console.log("Visa");

        $(".cc-type-list i").removeClass("highlight");
        $(".cc-type-list .fa-cc-visa").addClass("highlight");
        $(".cc-type i").hide();
        $(".fa-cc-visa").show();

    }
        

    // Mastercard 
    if (number.match(mastercard) != null)
        
     {
        console.log("Mastercard");

        $(".cc-type-list i").removeClass("highlight");
        $(".cc-type-list .fa-cc-mastercard").addClass("highlight");
        $(".cc-type i").hide();
        $(".fa-cc-mastercard").show();
    }

    // Discover
    if (number.match(discover) != null)
    {
        console.log("Discover");

        $(".cc-type-list i").removeClass("highlight");
        $(".cc-type-list .fa-cc-discover").addClass("highlight");
        $(".cc-type i").hide();
        $(".fa-cc-discover").show();

    }
        

    // JCB
    if (number.match(jcb) != null)
    {
        console.log("JCB");

        $(".cc-type-list i").removeClass("highlight");
        $(".cc-type-list .fa-cc-jcb").addClass("highlight");
        $(".cc-type i").hide();
        $(".fa-cc-jcb").show();
    }
   });
    
document.getElementById('image').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('preview-image').setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(file);
    }
});

$(document).ready(function() {
    $('#step2btn').click(function () {

        $('.inputReq').each(function() {
            if ($(this).is('.invalid')) {
                $(this).parent().find('.error').addClass('active');
            } else if (!$(this).is('.invalid')) {
                $(this).parent().find('.error').removeClass('active');
            }
        });
    });

});


$(document).ready(function() {
    $('#phone-mail').mask('+9999999999999', {
        placeholder: '_'
    });
});