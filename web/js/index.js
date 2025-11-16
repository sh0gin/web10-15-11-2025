let input = document.getElementById('user-password');

let newdiv = document.createElement('div');
input.parentElement.appendChild(newdiv);

input.addEventListener('input', function (elem) {
    input.classList.remove('border-danger', 'border-warning', 'border-success')

    if (/(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!#$%])[A-Za-z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'Надёжный пароль'
    } else if (/(?=.*[0-9])(?=.*[A-Z])(?=.*[a-z])[A-Za-z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'Хороший пароль, чтобы улучшить добавьте спец символы(!#$%)'
    } else if (/(?=.*[A-Z])(?=.*[a-z])[A-Za-z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'средний пароль, чтобы улучшить добавьте цифры и спец символы(!#$%)'
    } else if (input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'слабый пароль, чтобы улучшить добавьте латиницу двух регистров, цифры и спец символы(!#$%)'
    } else {
        newdiv.classList.add('d-none');
    }
})
