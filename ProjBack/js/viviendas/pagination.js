
function guardarPaginacion(select) {
    localStorage.setItem('habitatges_per_pagina', select.value);
    select.form.submit();
}
