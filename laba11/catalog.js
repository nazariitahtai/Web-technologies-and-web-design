let data = null;
let category = '';

$(document).ready(function () {
    $.getJSON('data/cars.json')
        .done(function (json) {
            data = json;
            category = getCategoryFromUrl();

            fillCategories();
            fillSelect('#brand', 'brand');
            fillSelect('#fuel', 'fuel');

            showCars();
        })
        .fail(function () {
            $('#cars').html('<p class="empty">Не вдалося завантажити data/cars.json. Відкрийте сайт через Live Server.</p>');
        });

    $('#q, #price-min, #price-max').on('input', showCars);
    $('#brand, #fuel, #sort').on('change', showCars);

    $('#filters').on('submit', function (event) {
        event.preventDefault();
        showCars();
    });

    $('#reset-filters').on('click', function () {
        $('#filters')[0].reset();
        category = '';
        showCars();
    });

    $('#categories').on('click', 'a', function (event) {
        event.preventDefault();
        category = $(this).data('category');
        showCars();
    });

    $('#cars').on('mouseenter', '.car-card', function () {
        $(this).find('img').fadeTo(150, 0.8);
    });
    $('#cars').on('mouseleave', '.car-card', function () {
        $(this).find('img').fadeTo(150, 1);
    });
});

function getCategoryFromUrl() {
    const id = new URLSearchParams(location.search).get('category');

    const found = $.grep(data.categories, function (item) {
        return item.id === id;
    });

    return found.length ? id : '';
}

function fillCategories() {
    const list = $('#categories');

    list.append(`<li><a href="catalog.html" data-category="">Усі автомобілі <span>${data.cars.length}</span></a></li>`);

    $.each(data.categories, function (i, item) {
        const count = $.grep(data.cars, function (car) {
            return car.category === item.id;
        }).length;

        list.append(`<li><a href="catalog.html?category=${item.id}" data-category="${item.id}">${item.name} <span>${count}</span></a></li>`);
    });
}

function fillSelect(selector, field) {
    const values = [];

    $.each(data.cars, function (i, car) {
        if ($.inArray(car[field], values) === -1) {
            values.push(car[field]);
        }
    });

    values.sort(function (a, b) {
        return a.localeCompare(b, 'uk');
    });

    $.each(values, function (i, value) {
        $(selector).append($('<option></option>').val(value).text(value));
    });
}

function getFilteredCars() {
    const text = $('#q').val().trim().toLowerCase();
    const brand = $('#brand').val();
    const fuel = $('#fuel').val();
    const minPrice = Number($('#price-min').val()) || 0;
    const maxPrice = Number($('#price-max').val()) || Infinity;

    const list = $.grep(data.cars, function (car) {
        const name = (car.brand + ' ' + car.model).toLowerCase();

        return (!category || car.category === category)
            && (!text || name.indexOf(text) !== -1)
            && (!brand || car.brand === brand)
            && (!fuel || car.fuel === fuel)
            && car.price >= minPrice
            && car.price <= maxPrice;
    });

    return sortCars(list, $('#sort').val());
}

function sortCars(list, type) {
    if (type === 'price-asc') {
        list.sort(function (a, b) { return a.price - b.price; });
    } else if (type === 'price-desc') {
        list.sort(function (a, b) { return b.price - a.price; });
    } else if (type === 'name') {
        list.sort(function (a, b) {
            return (a.brand + ' ' + a.model).localeCompare(b.brand + ' ' + b.model, 'uk');
        });
    } else {
        list.sort(function (a, b) { return b.year - a.year; });
    }

    return list;
}

function highlightFilters() {
    $('#q, #brand, #fuel, #price-min, #price-max').each(function () {
        $(this).css('border-color', $(this).val() ? '#397da3' : '');
    });
}

function showCars() {
    const list = getFilteredCars();
    const box = $('#cars').empty();

    $('#categories a').removeClass('active').filter(function () {
        return $(this).data('category') === category;
    }).addClass('active');

    highlightFilters();
    $('#found').text(list.length);

    if (list.length === 0) {
        box.html('<p class="empty">За вашим запитом автомобілів не знайдено</p>');
        return;
    }

    $.each(list, function (i, car) {
        const card = $(`
            <div class="photo car-card">
                <a href="car.html?id=${car.id}"><img src="${car.image}" alt="${car.brand} ${car.model}"></a>
                <p>${car.brand} ${car.model}</p>
                <div class="car-meta">${car.year} р. · ${car.fuel} · ${car.power} к.с.</div>
                <div class="price">${car.price.toLocaleString('uk-UA')} $</div>
                <a href="car.html?id=${car.id}" class="btn btn-small">Детальніше</a>
            </div>
        `);

        box.append(card.hide().fadeIn(250));
    });
}
