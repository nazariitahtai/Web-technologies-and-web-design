document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    const fileInput = document.getElementById('image');
    const preview = document.getElementById('imagePreview');
    if (fileInput && preview && fileInput.type === 'file') {
        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];
            if (file && file.type.startsWith('image/')) {
                preview.src = URL.createObjectURL(file);
            }
        });
    }

    document.querySelectorAll('.show-password').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            checkbox.closest('form').querySelectorAll('input[name^="password"]').forEach(function (input) {
                input.type = checkbox.checked ? 'text' : 'password';
            });
        });
    });

    document.querySelectorAll('select.auto-submit').forEach(function (select) {
        select.addEventListener('change', function () {
            select.form.submit();
        });
    });

    document.querySelectorAll('select').forEach(function (select) {
        const wrap = document.createElement('div');
        wrap.className = 'dd';
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'dd-button';
        const list = document.createElement('ul');
        list.className = 'dd-list';
        list.setAttribute('role', 'listbox');

        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        wrap.appendChild(button);
        wrap.appendChild(list);
        select.classList.add('dd-native');
        select.tabIndex = -1;

        const items = Array.from(select.options).map(function (option, index) {
            const li = document.createElement('li');
            li.className = 'dd-item';
            li.textContent = option.textContent;
            li.setAttribute('role', 'option');
            li.addEventListener('mousedown', function (event) {
                event.preventDefault();
                choose(index);
            });
            list.appendChild(li);
            return li;
        });

        function refresh() {
            const index = select.selectedIndex;
            button.textContent = index >= 0 ? select.options[index].textContent : '';
            items.forEach(function (li, i) {
                li.classList.toggle('selected', i === index);
            });
        }

        let active = -1;

        function highlight(index) {
            active = index;
            items.forEach(function (li, i) {
                li.classList.toggle('active', i === index);
            });
            if (items[index]) {
                list.scrollTop = items[index].offsetTop - list.clientHeight / 2;
            }
        }

        function open() {
            document.querySelectorAll('.dd.open').forEach(function (other) {
                other.classList.remove('open');
            });
            wrap.classList.add('open');
            highlight(select.selectedIndex);
        }

        function close() {
            wrap.classList.remove('open');
        }

        function choose(index) {
            close();
            if (index === select.selectedIndex) {
                return;
            }
            select.selectedIndex = index;
            refresh();
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        button.addEventListener('click', function () {
            if (wrap.classList.contains('open')) {
                close();
            } else {
                open();
            }
        });

        button.addEventListener('keydown', function (event) {
            const isOpen = wrap.classList.contains('open');
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                const next = (isOpen ? active : select.selectedIndex) + (event.key === 'ArrowDown' ? 1 : -1);
                if (next >= 0 && next < items.length) {
                    if (isOpen) {
                        highlight(next);
                    } else {
                        choose(next);
                    }
                }
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                if (isOpen) {
                    choose(active);
                } else {
                    open();
                }
            } else if (event.key === 'Escape') {
                close();
            }
        });

        button.addEventListener('blur', close);
        select.addEventListener('focus', function () { button.focus(); });
        select.addEventListener('change', refresh);

        new MutationObserver(function () {
            button.classList.toggle('invalid', select.classList.contains('invalid'));
        }).observe(select, { attributes: true, attributeFilter: ['class'] });

        refresh();
    });

    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            nav.classList.toggle('open');
        });
    }

    document.querySelectorAll('.flash-success').forEach(function (box) {
        setTimeout(function () {
            box.style.opacity = '0';
            setTimeout(function () { box.remove(); }, 500);
        }, 5000);
    });
});
