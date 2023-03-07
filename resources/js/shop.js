import $ from 'jquery';
window.$ = window.jQuery = $;

require('../../node_modules/bootstrap/dist/js/bootstrap');
require('../../node_modules/owl.carousel/dist/owl.carousel.min');

$(document).ready(function() {

  $(function() {
    var url = window.location.href;
    if (url.search('pr1') != -1) {
        $('html, body').animate({
            scrollTop: $('.products').offset().top
        }, 100);
    }
  });

  $('.mask').fadeOut();

  $(window).on('scroll', function(){
    if ($('.products').length > 0) {
      if($(window).scrollTop() >= $('.products').offset().top){
        $('.sidebar').addClass('sticky-top');
      }
      else
      {
        $('.sidebar').removeClass('sticky-top');
      }
    }
  });

  document.querySelectorAll("input[text]").forEach((element) => {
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

  function getVals(){
    // Get slider values
    let parent = this.parentNode;
    let slides = parent.getElementsByTagName("input");
      let slide1 = parseFloat( slides[0].value );
      let slide2 = parseFloat( slides[1].value );
    // Neither slider will clip the other, so make sure we determine which is larger
    if( slide2 > slide1 ){ let tmp = slide1; slide1 = slide2; slide2 = tmp; }
    var pr1 = new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(slide1);
    var pr2 = new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(slide2);
    let displayElement = parent.getElementsByClassName("rangeValues")[0];
        displayElement.innerHTML = pr1 + " تومان - " + pr2 + " تومان ";
        $('#pr1').attr('data-price', slide1);
        $('#pr2').attr('data-price', slide2);
  }

  window.onload = function(){
  // Initialize Sliders
  let sliderSections = document.getElementsByClassName("range-slider");
    for( let x = 0; x < sliderSections.length; x++ ){
      let sliders = sliderSections[x].getElementsByTagName("input");
      for( let y = 0; y < sliders.length; y++ ){
        if( sliders[y].type ==="range" ){
          sliders[y].oninput = getVals;
          // Manually trigger event first time to display values
          sliders[y].oninput();
        }
      }
    }
  }

});
