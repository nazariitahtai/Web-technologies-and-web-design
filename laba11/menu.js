$(document).ready(function () {
    $('#nav > li').hover(
        function () {
            $(this).children('ul').stop(true, true).slideDown(200);
        },
        function () {
            $(this).children('ul').stop(true, true).slideUp(150);
        }
    );

    const page = location.pathname.split('/').pop() || 'index.html';

    $('#nav > li > a').filter(function () {
        const href = $(this).attr('href');
        return href.indexOf('#') === -1 && href.split('?')[0] === page;
    }).addClass('current');
});
