import $ from 'jquery';
window.$ = window.jQuery = $;

require('../../node_modules/bootstrap/dist/js/bootstrap');
require('../../node_modules/owl.carousel/dist/owl.carousel.min');

$(document).ready(function() {

  $('.mask').fadeOut();

  $('[data-bs-toggle=tooltip]').tooltip();

  $(window).on('scroll', function(){
    if($(window).scrollTop() >= $('.main').offset().top){
      $('.sidebar').addClass('show-side');
    }
    else
    {
      $('.sidebar').removeClass('show-side');
    }
  });



  $('#slider').owlCarousel({
    items: 1,
    autoplay: true,
    loop: true,
    rtl: true,
    nav:false,
    dots:false,
    animateIn: 'animate__bounceInRight',
    animateOut: 'animate__bounceOutLeft',
  });

  $('#mostSelling').owlCarousel({
    autoplay: true,
    loop: true,
    rtl: true,
    nav:false,
    dots:true,
    center:true,
    responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:2,
            nav:false
        },
        1000:{
            items:6,
            nav:true,
        }
    }
  });
});
