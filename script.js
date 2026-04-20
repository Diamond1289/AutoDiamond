document.addEventListener("DOMContentLoaded", function() {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let hasError = false;
            const inputs = form.querySelectorAll('input[required]');

            inputs.forEach(input => {
                if (input.value.trim() === "") {
                    input.classList.add('input-error');
                    hasError = true;
                } else {
                    input.classList.remove('input-error');
                }

                // Проверка пароля на длину (минимум 6 символов)
                if (input.type === 'password' && input.value.length < 6) {
                    alert('Пароль должен быть не менее 6 символов');
                    input.classList.add('input-error');
                    hasError = true;
                }
            });

            if (hasError) {
                e.preventDefault(); // Отменяем отправку, если есть ошибки
            }
        });
    });
});