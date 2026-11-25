$(document).ready(function () {
    $('form').on('submit', function (event) {
        let valid = true;

        $(this).find('.error-msg').remove();
        $(this).find('input').removeClass('invalid');

        $(this).find('input').each(function () {
            const input = $(this);
            const value = input.val().trim();
            let error = '';

            if (value === '') {
                error = 'Поле не може бути порожнім';
            } else if (input.attr('type') === 'email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(value)) {
                error = 'Введіть коректний e-mail';
            } else if (input.attr('id') === 'password' && $('#password2').length && value.length < 6) {
                error = 'Пароль має містити мінімум 6 символів';
            } else if (input.attr('id') === 'password2' && value !== $('#password').val()) {
                error = 'Паролі не збігаються';
            }

            if (error) {
                valid = false;
                input.addClass('invalid');
                $('<span class="error-msg"></span>').text(error).insertAfter(input).hide().fadeIn(200);
            }
        });

        if (!valid) {
            event.preventDefault();
        }
    });

    $('form input').on('input', function () {
        $(this).removeClass('invalid').next('.error-msg').fadeOut(150, function () {
            $(this).remove();
        });
    });
});
