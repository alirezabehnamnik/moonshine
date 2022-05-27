import $ from 'jquery';
window.$ = window.jQuery = $;

require('../../node_modules/bootstrap/dist/js/bootstrap')



jQuery(document).ready(function($){
    $(window).on('scroll', function(){
        if($(window).scrollTop() >= $('.main').offset().top){
            $('.sidebar').addClass('show-side');
        }
        else
        {
            $('.sidebar').removeClass('show-side');
        }
 });
});

$(document).ready(function() {
    $('[data-toggle=stooltip]').tooltip({
      placement: 'right'
    });
});
