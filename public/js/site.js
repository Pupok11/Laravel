const phone = document.querySelector('#phone');

if (phone) {
    phone.addEventListener('input', function () {
        let digits = phone.value.replace(/\D/g, '');
        if (digits.startsWith('7') && digits.length === 11) {
            digits = '8' + digits.slice(1);
        }
        if (digits.length === 11 && digits.startsWith('8')) {
            phone.value = '8(' + digits.slice(1, 4) + ')' + digits.slice(4, 7)
                + '-' + digits.slice(7, 9) + '-' + digits.slice(9);
        }
    });
}

const password = document.querySelector('#password');
const toggle = document.querySelector('#toggle');
if (password && toggle) {
    toggle.addEventListener('click', function () {
        if (password.type === 'password') {
            password.type = 'text';
            toggle.textContent = 'Скрыть пароль';
        } else {
            password.type = 'password';
            toggle.textContent = 'Показать пароль';
        }
    });
}
