

<script  type="text/javascript" src="https://code.jquery.com/jquery-3.2.1.js"></script>

<script  type="text/javascript" src="js/jquery.js"></script>

<script type="text/javascript" src="js/bootstrap.min.js"></script>

<script type="text/javascript" src="js/main.js"></script>

<script type="text/javascript" src="js/script1.js"></script>





<script type="text/javascript" src="js/jportilio.min.js"></script>



<script type="text/javascript" src="engine1/wowslider.js"></script>

<script type="text/javascript" src="engine1/script.js"></script>

<script type="text/javascript" src="engine2/wowslider.js"></script>

<script type="text/javascript" src="engine2/script.js"></script>







<script type="text/javascript" src="js/parallax.js"></script>

<script  type="text/javascript" src="js/wow.min.js"></script>



<script type="text/javascript" src="js/jquery.counterup.min.js"></script>





<script type="text/javascript" src="js/owl.carousel.min.js"></script>

<script type="text/javascript" src="js/script2.js"></script>

<script type="text/javascript" src="js/owl.carousel.js"></script>

<script type="text/javascript" src="js/jquery.blueimp-gallery.min.js"></script>



<script type="text/javascript" src="js/jquery.sticky.js"></script>

<script type="text/javascript" src="js/scrollreveal.min.js"></script>

<script type="text/javascript" src="js/SmoothScroll.js"></script>

<script type="text/javascript" src="js/app.js"></script>

<script type="text/javascript" src="js/combine.js"></script>



<script type="text/javascript">

window.sr = ScrollReveal();



	window.sr = ScrollReveal({ reset: true });

 

sr.reveal('.header-01', { duration: 500});





sr.reveal('.nav-toggle', { duration: 500});

sr.reveal('.footer-copy', { duration: 500});

sr.reveal('h2', { duration: 500 });

</script>

<script>

jQuery(document).ready(function( $ ) {

        $('.counter').counterUp({

            delay: 10,

            time: 1000

        });

    });

</script>

<script>

$(document).ready(

    function(){

        $("#iceon").click(function () {

            $("#mp-menuu").toggle("slow");

        });



    });



</script>

<script>

$(window).scroll(function () {

    $(".parallax").css("background-position","80%"  + ($(this).scrollTop() / 20) + "%");

});

</script>

<script>

$(function() {

		var selectedClass = "";

		$(".fil-cat").click(function(){ 

		selectedClass = $(this).attr("data-rel"); 

     $("#portfolio").fadeTo(100, 0.1);

		$("#portfolio div").not("."+selectedClass).fadeOut().removeClass('scale-anm');

    setTimeout(function() {

      $("."+selectedClass).fadeIn().addClass('scale-anm');

      $("#portfolio").fadeTo(300, 1);

    }, 300); 

		

	});

});

</script>



<script>

$("#slideshow > div:gt(0)").hide();



setInterval(function() {

  $('#slideshow > div:first')

    .fadeOut(2000)

    .next()

    .fadeIn(2000)

    .end()

    .appendTo('#slideshow');

}, 4500);



    $(function() {

        $(".nav-toggle").click(function() {

            animate(".collapse", 'zoomIn');

            return false;

        });

    });

	

	 function animate(element_ID, animation) {

        $(element_ID).addClass(animation);

        var wait = window.setTimeout( function(){

            $(element_ID).removeClass(animation)}, 1300

        );

    }

</script>

<script>







	$(function() {

        $(".toggle-btn.active").click(function() {

            animate(".collapse", 'zoomOut');

            return false;

        });

    });

      function animate(element_ID, animation) {

        $(element_ID).addClass(animation);

        var wait = window.setTimeout( function(){

            $(element_ID).removeClass(animation)}, 1300

        );

    }

   

</script>

<script>

      $("#slider4").responsiveSlides({

        auto: true,

        pager: false,

        nav: true,

        speed: 500,

        namespace: "callbacks",

      

      });

  </script>



<script>

  new WOW().init();

</script>

<script>  





var rafId = null;

var delay = 0;

var lTime = 0;



function scroll() {

  var scrollTop = $(window).scrollTop();

  var height = $(window).height()

  var visibleTop = scrollTop + height;

  $('.reveal').each(function() {

    var $t = $(this);

    if ($t.hasClass('reveal_visible')) { return; }

    var top = $t.offset().top;

    if (top <= visibleTop) {

      if (top + $t.height() < scrollTop) {

        $t.removeClass('reveal_pending').addClass('reveal_visible');

      } else {

        $t.addClass('reveal_pending');

        if (!rafId) requestAnimationFrame(reveal);  

      }

    }

  });

}

function reveal() {

  rafId = null;

  var now = performance.now();

  

  if (now - lTime > delay) {

    lTime = now;

    var $ts = $('.reveal_pending');

    $($ts.get(0)).removeClass('reveal_pending').addClass('reveal_visible');  

  }

  

  

  if ($('.reveal_pending').length >= 1) rafId = requestAnimationFrame(reveal);

}



$(scroll);

$(window).scroll(scroll);

$(window).click(function() {

  $('.reveal').removeClass('reveal_visible').removeClass('reveal_pending');

  lTime = performance.now() + 50;

  var top = $(window).scrollTop();

  $(window).scrollTop(top === 0 ? 1 : top 1);

});

</script>



<script>

	var a = 0;

$(window).scroll(function() {



  var oTop = $('.counter').offset().top - window.innerHeight;

  if (a == 0 && $(window).scrollTop() > oTop) {

    $('.counter-value').each(function() {

      var $this = $(this),

        countTo = $this.attr('data-count');

      $({

        countNum: $this.text()

      }).animate({

          countNum: countTo

        },



        {



          duration: 12000,

          easing: 'swing',

          step: function() {

            $this.text(Math.floor(this.countNum));

          },

          complete: function() {

            $this.text(this.countNum);

            //alert('finished');

          }



        });

    });

    a = 1;

  }



});



</script>