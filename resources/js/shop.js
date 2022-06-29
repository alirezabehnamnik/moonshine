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

    let displayElement = parent.getElementsByClassName("rangeValues")[0];
        displayElement.innerHTML = slide1 + " تومان " + slide2 + " تومان ";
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

  $('.showModal').click(function() {
    const id = $(this).attr('data-id');
    const image = $(this).attr('data-image');
    $.ajax({
      url: 'shop/product_details/'+id,
      type: 'GET',
      data: {
        "id": id
      },
      success:function(data) {
        let d = data[0];
        $('#title').html("خرید "+d.data.name);
        $('#image').attr('src', image);
        $('#image').attr('alt', d.data.name);
        $('#details').html(d.data.details);
        $('#price').html('<i class="fas fa-dollar" aria-hidden="true"></i> قیمت: ' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(d.data.price) + ' تومان');
        $('#id').val(d.data.id);
        $('#finalPrice').html('<i class="fas fa-dollar" aria-hidden="true"></i> قیمت نهایی: ' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(d.data.price) + ' تومان');
        $('#finalPrice').attr('data-price', d.data.price);
        let op = "";
        let title = `<span> <i class="fas fa-list-check" aria-hidden="true"></i> گزینه ها </span> <br /> <br />`;
        if (d.options.length != 0) {
          $.each(d.options, function(k, v) {

              // If it's Select
              if (v.type == 'select') {
                op += '<div class="col-12 mb-3"> ' + v.name + ' (+' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(v.price) + ' تومان): <select id="selectList" onchange="updatePrice()" data-price="'+ v.price +'" class="form-control" name="options[]"> <option value=""> هیچکدام </option> ';
                $.each(v.value, function(a, b) {
                  op += '<option value="' + b + '">' + b + '</option>';
                });
                op += `</select> </div>`;
              }

              // If it's Radio
              if (v.type == 'radio') {
                op += '<div class="col-12 mb-3"> ' + v.name + ' (+' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(v.price) + ' تومان): ';
                op += `<div class="form-check form-check-inline">
                  <input class="form-check-input" onchange="updatePrice()" type="radio" name="options[]" id="radio0" value="0" checked>
                  <label class="form-check-label" for="radio0"> هیچکدام </label>
                </div>`;
                $.each(v.value, function(a, b) {
                  op += `
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" onchange="updatePrice()" data-price="${v.price}" type="radio" name="options[]" id="radio${b}" value="${b}">
                    <label class="form-check-label" for="radio${b}">${b}</label>
                  </div>
                  `;
                });
                op += `</div>`;
              }

              // If it's checkbox
              if (v.type == 'checkbox') {
                op += '<div class="col-12 mb-3"> ' + v.name + ' (+' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(v.price) + ' تومان): ';
                $.each(v.value, function(a, b) {
                  op += `
                  <div class="mb-3 form-check form-check-inline">
                    <input type="checkbox" name="options[]" onchange="updatePrice()" data-price="${v.price}" value="${b}" class="form-check-input price" id="check${b}">
                    <label class="form-check-label" for="check${b}"> ${b} </label>
                  </div>
                  `;
                });
                op += `</div>`;
              }
              $('#options').html(title + op);
          });
        } else {
          $('#options').html('');
        }


      }
    });
  });


});
