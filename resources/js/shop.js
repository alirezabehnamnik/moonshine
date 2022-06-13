import $ from 'jquery';
window.$ = window.jQuery = $;

require('../../node_modules/bootstrap/dist/js/bootstrap');
require('../../node_modules/owl.carousel/dist/owl.carousel.min');

$(document).ready(function() {

  $('.mask').fadeOut();

  $(window).on('scroll', function(){
    if($(window).scrollTop() >= $('.products').offset().top){
      $('.sidebar').addClass('sticky-top');
    }
    else
    {
      $('.sidebar').removeClass('sticky-top');
    }
  });

  document.querySelectorAll("input").forEach((element) => {
    element.addEventListener("blur", (event) => {
      if (event.target.value != "") {
        event.target.nextElementSibling.classList.add("filled");
      } else {
        event.target.nextElementSibling.classList.remove("filled");
      }
    });
  });

  $('[data-bs-toggle=tooltip]').tooltip();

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

  $("#slider-range").slider({
    range: true,
    min: 0,
    max: 3500,
    step: 50,
    slide: function( event, ui ) {
      $( "#min-price").html(ui.values[ 0 ]);

      suffix = '';
      if (ui.values[ 1 ] == $( "#max-price").data('max') ){
         suffix = ' +';
      }
      $( "#max-price").html(ui.values[ 1 ] + suffix);
    }
  })


});
