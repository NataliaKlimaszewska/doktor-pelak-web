document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-test-button]');

    if (!button) {
        return;
    }

    const panel = button.closest('.vein-test');
    const checked = panel.querySelectorAll('input:checked').length;
    const result = panel.querySelector('[data-test-result]');

    result.value = checked
        ? 'Warto umowic konsultacje i omowic objawy z lekarzem.'
        : 'Brak zaznaczonych objawow. Obserwuj samopoczucie i reaguj na zmiany.';
});
