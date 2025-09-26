$(document).ready(function(){
    $('.owl-carousel').owlCarousel({
      aoutplay: true,
      loop:true,
      margin:15,
      nav: true,
      navText : ["<i class='fa fa-chevron-left'></i>","<i class='fa fa-chevron-right'></i>"],
      autoplay:true,
      smartSpeed: 1000,
      autoplayTimeout:3000,
      autoplayHoverPause:false,
      responsive:{
          0:{
              items:1
          },
          600:{
              items:3
          },
          1000:{
              items:5
          }
      }
      })
      });