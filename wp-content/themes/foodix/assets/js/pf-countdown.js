(function($){
    'use strict';

    $(document).ready(function(){
        const countdownEls = document.querySelectorAll('.offer-countdown');

        countdownEls.forEach(function (countdownEl) {
            const simplyCountdown = countdownEl.querySelector('.simply-countdown');

            const year = parseInt(countdownEl.dataset.year);
            const month = parseInt(countdownEl.dataset.month) - 1;
            const day = parseInt(countdownEl.dataset.day);
            const hour = parseInt(countdownEl.dataset.hour);
            const minute = parseInt(countdownEl.dataset.minute);
            const second = parseInt(countdownEl.dataset.second);

            const endDate = new Date(year, month, day, hour, minute, second).getTime();

            const interval = setInterval(updateCountdown, 1000);

            function updateCountdown() {
                const now = new Date().getTime();
                const distance = endDate - now;

                if (distance < 0) {
                    simplyCountdown.innerHTML = (typeof tp_expired_text !== 'undefined' && tp_expired_text.expired) ? tp_expired_text.expired : 'EXPIRED';
                    clearInterval(interval);
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                simplyCountdown.querySelector('.simply-days-section .simply-amount').textContent = String(days).padStart(2, '0');
                simplyCountdown.querySelector('.simply-hours-section .simply-amount').textContent = String(hours).padStart(2, '0');
                simplyCountdown.querySelector('.simply-minutes-section .simply-amount').textContent = String(minutes).padStart(2, '0');
                simplyCountdown.querySelector('.simply-seconds-section .simply-amount').textContent = String(seconds).padStart(2, '0');
            }

            updateCountdown();
        });
    });

})(jQuery);
