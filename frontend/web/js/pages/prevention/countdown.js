const second = 1000,
    minute = second * 60,
    hour = minute * 60,
    day = hour * 24

function updateCountdown() {
    var currentDate = new Date()

    var savedCountdown = localStorage.getItem('countdown')

    if (savedCountdown) {
        currentDate.setTime(Number(savedCountdown))
    } else {
        currentDate.setHours(currentDate.getHours() + 1)
    }

    var countDown = currentDate.getTime(),
        x = setInterval(function () {
            var now = new Date().getTime(),
                distance = countDown - now

            if (distance < 0) {
                currentDate.setHours(currentDate.getHours() + 1)
                countDown = currentDate.getTime()
                distance = countDown - now
            }

            document.getElementById('days').innerText = Math.floor(distance / (day)),
                document.getElementById('hours').innerText = Math.floor((distance % (day)) / (hour)),
                document.getElementById('minutes').innerText = Math.floor((distance % (hour)) / (minute)),
                document.getElementById('seconds').innerText = Math.floor((distance % (minute)) / second)

            localStorage.setItem('countdown', countDown.toString())
        }, second)
}
updateCountdown()
setInterval(updateCountdown, hour)
