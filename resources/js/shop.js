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

  // Add to Card modal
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
        $('#product_id').val(d.data.id);
        let fprice = 0;
        if (d.data.off != 0) {
          fprice = d.data.price - ((d.data.price * d.data.off) / 100);
          $('#price').html('<i class="fas fa-dollar" aria-hidden="true"></i> قیمت: <del> ' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(d.data.price) + ' تومان </del> <span style="margin-right:10px;">' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(fprice) + ' تومان </span>');
        } else {
          fprice = d.data.price;
          $('#price').html('<i class="fas fa-dollar" aria-hidden="true"></i> قیمت: ' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(d.data.price) + ' تومان');
        }
        $('#finalPrice').html('<i class="fas fa-dollar" aria-hidden="true"></i> قیمت نهایی: ' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(fprice) + ' تومان');
        $('#finalPrice').attr('data-price', fprice);
        let op = "";
        let title = `<span> <i class="fas fa-list-check" aria-hidden="true"></i> گزینه ها </span> <br /> <br />`;
        if (d.options.length != 0) {
          $.each(d.options, function(k, v) {
            let required_star = '';
            let required = '';
              if (v.required != 0) {
                required_star = '<span class="required"> * </span>';
                required = 'required';
              }
              // If it's Select
              if (v.type == 'select') {
                op += '<div class="col-12 mb-3"> ' + required_star + v.name + ': <select id="selectList" onchange="updatePrice(this)" data-price="'+ v.price +'" class="form-control" name="select" '+ required +'> <option value="0" data-price="0"> هیچکدام </option> ';
                $.each(v.value, function(a, b) {
                    op += '<option data-price="'+ v.price[a] +'" value="' + b + '-' + v.id + '">' + b + ' (+' + new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(v.price[a]) +' تومان) </option>';
                });
                op += `</select> </div> <span class="text-danger" id="select-error"></span>`;
              }

              // If it's Radio
              if (v.type == 'radio') {
                op += '<div class="col-12 mb-3"> ' + required_star + v.name + ': ';
                op += `</br> <div class="form-check form-check-inline">
                  <input class="form-check-input" onchange="updatePrice(this)" type="radio" name="radio" id="radio0" value="0" checked>
                  <label class="form-check-label" for="radio0"> هیچکدام </label>
                </div> </br>`;
                $.each(v.value, function(a, b) {
                  op += `
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" onchange="updatePrice(this)" data-price="${v.price[a]}" type="radio" name="radio" id="radio${b}" value="${b}-${v.id}" ${required}>
                    <label class="form-check-label" for="radio${b}">${b} (+ ${new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(v.price[a])} تومان)</label>
                  </div>
                  </br>
                  `;
                });
                op += `</div> <span class="text-danger" id="radio-error"></span>`;
              }

              // If it's checkbox
              if (v.type == 'checkbox') {
                op += '<div class="col-12 mb-3"> ' + required_star + v.name + ': </br>';
                $.each(v.value, function(a, b) {
                  op += `
                  <div class="mb-3 form-check form-check-inline">
                    <input type="checkbox" name="checkbox[]" onchange="updatePrice(this)" data-price="${v.price[a]}" value="${b}-${v.id}" class="form-check-input price" id="check${b}" ${required}>
                    <label class="form-check-label" for="check${b}"> ${b} (+ ${new Intl.NumberFormat('fa-IR', { maximumSignificantDigits: 3 }).format(v.price[a])} تومان) </label>
                  </div>
                  </br>
                  `;
                });
                op += `</div> <span class="text-danger" id="checkbox-error"></span>`;
              }
              $('#options').html(title + op);
          });
        } else {
          $('#options').html('');
        }


      }
    });
  });

    // $('#tests2').on('click', function (e) {
    //     const options = [];
    //     var checkbox = document.getElementsByName("checkbox[]");
    //     if ($(checkbox).is(':checked')) {
    //         let checkbox_array = [];
    //         let checkbox_obj = {};
    //         let ck = [];
    //         for (var i = 0; checkbox[i]; ++i) {
    //             if (checkbox[i].checked) {
    //                 checkbox_array = checkbox[i].value.split('-');
    //                 ck.push(checkbox_array[0]);
    //             }
    //         }
    //         checkbox_obj['id'] = checkbox_array[1];
    //         checkbox_obj['value'] = ck.toString();
    //         checkbox_obj['price'] = checkbox;
    //         options.push(checkbox_obj);
    //     }
    //     console.log(options)
    //     $('#tests').html(options);
    // });

//   // save cart modal info
  $('#addToCardForm').on('submit',function(e){
    e.preventDefault();

    var options = new Array();

    let radio = $("input[type='radio'][name='radio']:checked");
    if (radio.length > 0 && radio.val() != 0) {
      let radio_array = [];
      let radio_obj = {}
      radio_array = radio.val().split('-');
      radio_obj['id'] = radio_array[1];
      radio_obj['value'] = radio_array[0];
      options.push(radio_obj);
    }

    var e = document.getElementById("selectList");
    if (e) {
      let select = e.options[e.selectedIndex].value;
      if (select != '') {
        let select_array = [];
        let select_obj = {}
        select_array = select.split('-');
        select_obj['id'] = select_array[1];
        select_obj['value'] = select_array[0];
        options.push(select_obj);
      }
    }

    var checkbox = document.getElementsByName("checkbox[]");
    if ($(checkbox).is(':checked')) {
      let checkbox_array = [];
      let checkbox_obj = {};
      let ck = [];
      for(var i=0; checkbox[i]; ++i){
        if(checkbox[i].checked){
          checkbox_array = checkbox[i].value.split('-');
          ck.push(checkbox_array[0]);
        }
      }
      checkbox_obj['id'] = checkbox_array[1];
      checkbox_obj['value'] = ck.toString();
      options.push(checkbox_obj);
    }
    delete options[0];
    options = options.filter(function (val) { return val });;
    let quantity = $('#quantity').val();
    let product_id = $('#product_id').val();
    let details = $('#detailsInput').val();
    let token = $('#token').val();
    $.ajax({
      url: "shop/cart/add",
      type:"POST",
      data:{
        "_token": token,
        product_id:product_id,
        options:options,
        quantity:quantity,
        details:details,
      },
      success:function(res){
        console.log('res',res);
        location.reload();
      },
      error: function(err) {
        console.log('err',err);
        if (err.status == 401) {
          window.location.replace("/login");
        }
       }
     });

  });

});
