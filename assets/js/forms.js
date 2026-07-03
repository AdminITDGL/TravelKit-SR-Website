/* TravelKit SR — Client-side form validation (progressive enhancement)
 * Backend must still validate — never trust the client.
 */
(function () {
    'use strict';
    const forms = document.querySelectorAll('form[data-tk-form]');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
            }
            form.classList.add('was-validated');
        }, false);

        // Live-strip common validity errors on input
        form.querySelectorAll('input, textarea, select').forEach(field => {
            field.addEventListener('input', () => {
                if (field.validity.valid) field.setCustomValidity('');
            });
        });
    });
})();
