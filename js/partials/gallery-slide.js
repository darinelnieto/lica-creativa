// JS for partial: gallery-slide\n
$(()=>{
    $('.gallery-slide').owlCarousel({
        autoplay: true,
        loop:true,
        nav:false,
        dots:false,
        autoWidth:true,
        center:true,
        margin:0,
        autoplayHoverPause:true,
        autoplayTimeout:5000,
        smartSpeed:5000,
        slideTransition:'linear',
    }).css({'opacity':1});
})