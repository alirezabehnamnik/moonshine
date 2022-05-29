import $ from 'jquery';
window.$ = window.jQuery = $;

require('../../node_modules/bootstrap/dist/js/bootstrap')
require('../../node_modules/owl.carousel/dist/owl.carousel.min')

$(document).ready(function() {

  $(window).on('scroll', function(){
    if($(window).scrollTop() >= $('.main').offset().top){
      $('.sidebar').addClass('show-side');
    }
    else
    {
      $('.sidebar').removeClass('show-side');
    }
  });

  $('[data-toggle=stooltip]').tooltip({
    placement: 'right'
  });

  $('.owl-carousel').owlCarousel({
    items: 1,
    autoplay: true,
    loop: true,
    lazyLoad: true,
    rtl: true,
    nav:false,
    dots:false,
    autoHeight: true,
    animateIn: 'animate__bounceInRight',
    animateOut: 'animate__bounceOutLeft',
  });
});
