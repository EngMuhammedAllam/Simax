$(document).ready(function(){
    $('.loading').fadeOut();
    $('#GOTOTOP').on('click', function(){
            $("html, body").animate({ scrollTop: 0 }, 600);
    });

    $(window).scroll(function(){
        if($(window).scrollTop() >= 100){
            $('#GOTOTOP').fadeIn();
        }
        else{
            $('#GOTOTOP').fadeOut(); 
        }    
    })
    
})