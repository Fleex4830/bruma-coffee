


window.togglePassword = function (fieldId, button) {
    const input = document.getElementById(fieldId);

    if (input.type === 'password') {
        input.type = 'text';
        button.querySelector('.eye-icon').textContent = '👁';
        button.setAttribute('aria-label', 'Ocultar contraseña');
    } else {
        input.type = 'password';
        button.querySelector('.eye-icon').textContent = '👁';
        button.setAttribute('aria-label', 'Mostrar contraseña');
    }
};