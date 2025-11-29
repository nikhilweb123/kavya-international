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
<script type="text/javascript" src="js/SmoothScroll.js"></script>
<script type="text/javascript" src="js/parallax.js"></script>
<script  type="text/javascript" src="js/wow.min.js"></script>
<script type="text/javascript" src="js/jquery.counterup.min.js"></script>
<script type="text/javascript" src="js/owl.carousel.min.js"></script>
<script type="text/javascript" src="js/script2.js"></script>
<script type="text/javascript" src="js/owl.carousel.js"></script>
<script type="text/javascript" src="js/jquery.blueimp-gallery.min.js"></script>
<script type="text/javascript" src="js/jquery.sticky.js"></script>
<script type="text/javascript" src="js/scrollreveal.min.js"></script>
<script type="text/javascript" src="js/app.js"></script>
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
