function showError(input, message) {
    input.classList.add('invalid');
    const box = input.closest('.field').querySelector('.error-msg');
    if (box) {
        box.textContent = message;
    }
}

function clearError(input) {
    input.classList.remove('invalid');
    const box = input.closest('.field').querySelector('.error-msg');
    if (box) {
        box.textContent = '';
    }
}

function validateForm(form, rules) {
    let valid = true;

    for (const name in rules) {
        const input = form.elements[name];
        if (!input) {
            continue;
        }
        const message = rules[name](input.value.trim(), form);
        if (message) {
            showError(input, message);
            if (valid) {
                input.focus();
            }
            valid = false;
        } else {
            clearError(input);
        }
    }
    return valid;
}

function attachValidation(formId, rules) {
    const form = document.getElementById(formId);
    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        if (!validateForm(form, rules)) {
            event.preventDefault();
        }
    });

    for (const name in rules) {
        const input = form.elements[name];
        if (input) {
            input.addEventListener('input', function () {
                if (input.classList.contains('invalid')) {
                    const message = rules[name](input.value.trim(), form);
                    message ? showError(input, message) : clearError(input);
                }
            });
        }
    }
}

const LOGIN_RE = /^[A-Za-z0-9_]{3,30}$/;
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

attachValidation('registerForm', {
    login: function (v) {
        if (v === '') return 'Введіть логін.';
        if (!LOGIN_RE.test(v)) return 'Логін: 3-30 символів (латинські літери, цифри, _).';
        return '';
    },
    email: function (v) {
        if (v === '') return 'Введіть e-mail.';
        if (!EMAIL_RE.test(v)) return 'Невірний формат e-mail (приклад: name@mail.com).';
        return '';
    },
    full_name: function (v) {
        if (v.length < 3) return 'Вкажіть ім\'я та прізвище (від 3 символів).';
        if (/\d/.test(v)) return 'Ім\'я не повинно містити цифр.';
        return '';
    },
    password: function (v) {
        if (v.length < 6) return 'Пароль має містити не менше 6 символів.';
        if (!/[A-Za-z]/.test(v) || !/\d/.test(v)) return 'Пароль має містити латинську літеру та цифру.';
        return '';
    },
    password2: function (v, form) {
        if (v === '') return 'Повторіть пароль.';
        if (v !== form.elements.password.value.trim()) return 'Паролі не збігаються.';
        return '';
    }
});

attachValidation('loginForm', {
    login: function (v) {
        return v === '' ? 'Введіть логін або e-mail.' : '';
    },
    password: function (v) {
        return v === '' ? 'Введіть пароль.' : '';
    }
});

attachValidation('filterForm', {
    price_max: function (v, form) {
        const min = form.elements.price_min.value;
        if (min !== '' && Number(min) < 0) return 'Ціна не може бути від\'ємною.';
        if (v !== '' && Number(v) < 0) return 'Ціна не може бути від\'ємною.';
        if (min !== '' && v !== '' && Number(min) > Number(v)) return 'Мінімальна ціна більша за максимальну.';
        return '';
    }
});

const currentYear = new Date().getFullYear();

attachValidation('carForm', {
    category_id: function (v) { return v === '' ? 'Оберіть категорію.' : ''; },
    brand_id:    function (v) { return v === '' ? 'Оберіть виробника.' : ''; },
    model:       function (v) { return v === '' ? 'Вкажіть назву моделі.' : ''; },
    year: function (v) {
        const y = Number(v);
        if (!Number.isInteger(y) || y < 1950 || y > currentYear + 1) {
            return 'Рік має бути від 1950 до ' + (currentYear + 1) + '.';
        }
        return '';
    },
    price: function (v) {
        return (v === '' || isNaN(v) || Number(v) <= 0) ? 'Ціна має бути додатним числом.' : '';
    },
    engine: function (v) { return v === '' ? 'Вкажіть двигун (напр. 2.0 л).' : ''; },
    power_hp: function (v) {
        const p = Number(v);
        return (!Number.isInteger(p) || p < 30 || p > 2000) ? 'Потужність: від 30 до 2000 к.с.' : '';
    },
    color: function (v) { return v === '' ? 'Вкажіть колір.' : ''; },
    image: function (v, form) {
        const file = form.elements.image.files[0];
        if (!file) return '';
        if (!/\.(jpe?g|png|webp)$/i.test(file.name)) return 'Дозволено лише JPG, PNG або WEBP.';
        if (file.size > 3 * 1024 * 1024) return 'Розмір файлу не повинен перевищувати 3 МБ.';
        return '';
    }
});

attachValidation('categoryForm', {
    name: function (v) { return (v.length < 2 || v.length > 50) ? 'Назва: від 2 до 50 символів.' : ''; }
});

attachValidation('brandForm', {
    name:    function (v) { return (v.length < 2 || v.length > 50) ? 'Назва: від 2 до 50 символів.' : ''; },
    country: function (v) { return v.length < 2 ? 'Вкажіть країну виробника.' : ''; }
});
