// JS for partial: header\n
$(() => {
    const toggleHeaderTheme = () => {
        $('header').toggleClass('dark', $(window).scrollTop() > 10);
    };
    toggleHeaderTheme();
    $(window).on('scroll', toggleHeaderTheme);
    if($(window).width() < 1024) {
        $('.menu-btn').on('click', function(){
            $('.navlinks').toggleClass('open');
            $(this).toggleClass('closed');
        });
    }
});