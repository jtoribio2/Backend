
document.addEventListener('DOMContentLoaded', function () {
    const tarjetas = document.querySelectorAll('.property-card');

    tarjetas.forEach(function (tarjeta) {

        tarjeta.addEventListener('click', function (event) {
            if (event.target.closest('button, a, form, input, select, textarea')) {
                return;
            }

            window.location.href = tarjeta.dataset.url;
        });

        tarjeta.addEventListener('keydown', function (event) {
            if (event.target !== tarjeta) {
                return;
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                window.location.href = tarjeta.dataset.url;
            }
        });

    });
});
