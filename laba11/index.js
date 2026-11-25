$(document).ready(function () {
    $.getJSON('data/cars.json')
        .done(function (data) {
            showStats(data);
            showSlider(data.cars);
            showCategories(data);
        })
        .fail(function () {
            $('.content').prepend('<p class="empty">Не вдалося завантажити data/cars.json. Відкрийте сайт через Live Server.</p>');
        });
});

function showStats(data) {
    const brands = [];
    let minPrice = data.cars[0].price;

    $.each(data.cars, function (i, car) {
        if ($.inArray(car.brand, brands) === -1) {
            brands.push(car.brand);
        }
        if (car.price < minPrice) {
            minPrice = car.price;
        }
    });

    countUp('#stat-cars', data.cars.length);
    countUp('#stat-categories', data.categories.length);
    countUp('#stat-brands', brands.length);
    $('#stat-price').text('від ' + minPrice.toLocaleString('uk-UA') + ' $');
}

function countUp(selector, value) {
    $({ n: 0 }).animate({ n: value }, {
        duration: 800,
        step: function (now) {
            $(selector).text(Math.round(now));
        },
        complete: function () {
            $(selector).text(value);
        }
    });
}

function showSlider(cars) {
    const newest = cars.slice().sort(function (a, b) {
        return b.year - a.year;
    }).slice(0, 4);

    const slider = $('#slider');
    const dots = $('<div class="dots"></div>');

    $.each(newest, function (i, car) {
        slider.append(`
            <a class="slide" href="car.html?id=${car.id}">
                <img src="${car.image}" alt="${car.brand} ${car.model}">
                <div class="caption">${car.brand} ${car.model} · ${car.year} р. · ${car.price.toLocaleString('uk-UA')} $</div>
            </a>
        `);
        dots.append('<span class="dot"></span>');
    });

    slider.append('<button type="button" class="arrow prev">&#10094;</button>');
    slider.append('<button type="button" class="arrow next">&#10095;</button>');
    slider.append(dots);

    const slides = slider.find('.slide');
    const dotItems = dots.find('.dot');
    const count = slides.length;
    let current = 0;
    let timer;

    function goTo(index) {
        index = (index + count) % count;

        slides.eq(current).stop(true, true).fadeOut(400);
        slides.eq(index).stop(true, true).fadeIn(400);
        dotItems.eq(current).removeClass('active');
        dotItems.eq(index).addClass('active');

        current = index;
    }

    function start() {
        timer = setInterval(function () {
            goTo(current + 1);
        }, 4000);
    }

    function stop() {
        clearInterval(timer);
    }

    slides.eq(0).show();
    dotItems.eq(0).addClass('active');

    slider.on('click', '.prev', function () {
        goTo(current - 1);
    });
    slider.on('click', '.next', function () {
        goTo(current + 1);
    });
    dotItems.on('click', function () {
        goTo($(this).index());
    });
    slider.hover(stop, start);

    start();
}

function showCategories(data) {
    $.each(data.categories, function (i, category) {
        const count = $.grep(data.cars, function (car) {
            return car.category === category.id;
        }).length;

        const card = $(`
            <a class="photo category-card" href="catalog.html?category=${category.id}">
                <img src="${category.image}" alt="${category.name}">
                <p>${category.name}</p>
                <span class="muted">${category.description}</span>
                <span class="badge">${count} авто</span>
            </a>
        `);

        $('#categories').append(card.hide().fadeIn(400));
    });
}
