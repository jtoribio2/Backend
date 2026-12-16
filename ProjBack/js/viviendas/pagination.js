
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('per_pagina');
    const valoresPermitidos = ['5', '10', '15', '20'];

    const paginacionGuardada = localStorage.getItem('habitatges_per_pagina');

    const parametros = new URLSearchParams(window.location.search);
    const paginacionURL = parametros.get('per_pagina');

    // Si la URL contiene una paginación válida, guardarla.
    if (valoresPermitidos.includes(paginacionURL)) {
        localStorage.setItem('habitatges_per_pagina', paginacionURL);

    // Si no hay paginación en la URL, recuperar la preferencia guardada.
    } else if (valoresPermitidos.includes(paginacionGuardada)) {
        parametros.set('per_pagina', paginacionGuardada);
        parametros.delete('pagina');

        const nuevaURL = window.location.pathname + '?' + parametros.toString();

        window.location.replace(nuevaURL);
        return;
    }

    // Actualizar el selector.
    if (select && valoresPermitidos.includes(paginacionURL)) {
        select.value = paginacionURL;
    }
});

// Guardar la preferencia seleccionada.
function guardarPaginacion(select) {
    localStorage.setItem('habitatges_per_pagina', select.value);
    select.form.submit();
}
