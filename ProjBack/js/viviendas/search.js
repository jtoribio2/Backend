
'use strict';

/**
 * Buscador dinàmic d'habitatges.
 *
 * Permet filtrar les targetes per:
 * - Direcció
 * - Descripció
 * - DNI del propietari
 *
 * També actualitza el comptador i el missatge
 * quan no hi ha resultats.
 */

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('search');
    const propertyCards = document.querySelectorAll('.property-card');
    const noResults = document.getElementById('no-results');
    const totalProperties = document.getElementById('total-properties');

    // Evitem errors si el component no existeix a la pàgina.
    if (!searchInput || !noResults || !totalProperties) {
        return;
    }

    searchInput.addEventListener('input', function () {
        const searchValue = this.value
            .toLocaleLowerCase('es')
            .trim();

        let visibleCards = 0;

        propertyCards.forEach((card) => {
            const content = (card.dataset.search || '')
                .toLocaleLowerCase('es');

            const matches = content.includes(searchValue);

            card.hidden = !matches;

            if (matches) {
                visibleCards++;
            }
        });

        // Actualitzem el comptador.
        totalProperties.textContent = visibleCards;

        // Mostrem el missatge si no hi ha resultats.
        noResults.hidden = visibleCards !== 0;
    });
});
