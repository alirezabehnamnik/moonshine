require('./bootstrap');

import $ from 'jquery';
window.$ = window.jQuery = $;

jQuery(document).ready(function($){
    $(window).on('scroll', function(){
        if($(window).scrollTop() >= $('.main').offset().top){
            $('.sidebar').addClass('show-side');
        }
        else
        {
            $('.sidebar').removeClass('show-side');
            //or use $('.menu').removeClass('addclass');
        }
 });
});
