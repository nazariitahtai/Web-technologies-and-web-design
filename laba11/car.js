$(document).ready(function () {
    const id = new URLSearchParams(location.search).get('id');

    $.getJSON('data/cars.json')
        .done(function (data) {
            const found = $.grep(data.cars, function (item) {
                return item.id === id;
            });

            if (found.length === 0) {
                showError('Автомобіль не знайдено');
                return;
            }

            showCar(found[0], data);
        })
        .fail(function () {
            showError('Не вдалося завантажити data/cars.json. Відкрийте сайт через Live Server.');
        });

    $('#toggle-description').on('click', function () {
        $('#description').slideToggle(250);
        $(this).text($(this).text() === 'Сховати' ? 'Показати' : 'Сховати');
    });
});

function showError(text) {
    $('#content').html('<p class="empty">' + text + '</p>');
}

function showCar(car, data) {
    const category = $.grep(data.categories, function (item) {
        return item.id === car.category;
    })[0];

    const name = car.brand + ' ' + car.model;

    document.title = name + ' - AutoDrive';

    $('#breadcrumbs').html(`
        <a href="catalog.html">Каталог</a> &rsaquo;
        <a href="catalog.html?category=${category.id}">${category.name}</a> &rsaquo;
        <span>${name}</span>
    `);

    $('#car').html(`
        <div class="car-photo">
            <img src="${car.image}" alt="${name}">
        </div>

        <div class="car-info">
            <h2>${name}</h2>
            <div class="price price-big">${car.price.toLocaleString('uk-UA')} $</div>

            <table class="specs">
                <caption>Технічні характеристики</caption>
                <tr><th>Виробник</th><td>${car.brand} (${car.country})</td></tr>
                <tr><th>Категорія</th><td>${category.name}</td></tr>
                <tr><th>Рік випуску</th><td>${car.year}</td></tr>
                <tr><th>Двигун</th><td>${car.engine}</td></tr>
                <tr><th>Потужність</th><td>${car.power} к.с.</td></tr>
                <tr><th>Тип пального</th><td>${car.fuel}</td></tr>
                <tr><th>Коробка передач</th><td>${car.transmission}</td></tr>
                <tr><th>Привід</th><td>${car.drive}</td></tr>
                <tr><th>Колір</th><td>${car.color}</td></tr>
            </table>
        </div>
    `);

    $('#description').text(car.description);
    $('#similar-title').text('Інші автомобілі категорії «' + category.name + '»');
    $('#back').attr('href', 'catalog.html?category=' + category.id);

    const similar = $.grep(data.cars, function (item) {
        return item.category === car.category && item.id !== car.id;
    }).slice(0, 3);

    $.each(similar, function (i, item) {
        $('#similar').append(`
            <a class="photo car-card" href="car.html?id=${item.id}">
                <img src="${item.image}" alt="${item.brand} ${item.model}">
                <p>${item.brand} ${item.model}</p>
                <div class="price">${item.price.toLocaleString('uk-UA')} $</div>
            </a>
        `);
    });

    $('#car-page').fadeIn(300);
}
