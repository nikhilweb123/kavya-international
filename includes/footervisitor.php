<?php
$count_file = 'visitor_count.txt';

if (!file_exists($count_file)) {
    file_put_contents($count_file, 0);
}

$cnt = (int)file_get_contents($count_file);
$cnt++;
file_put_contents($count_file, $cnt);
?>

<div class="footer">
  <div class="container-fluid">
    <div class="row">
      <!--<div class=" col-lg-1 col-md-1 space-01">
        <div class="social-footericon">
          <ul>
            <li><a href="https://www.facebook.com/Kavya-International-1924828084417455/" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
            <li><a href="https://plus.google.com/111044066616882594658" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
            <li><a href="https://www.instagram.com/kavya.international/" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
            <li><a href="https://www.skype.com/en/" target="_blank"><i class="fa fa-skype" aria-hidden="true"></i></a></li>
            <li><a href="https://twitter.com/kavya_2017" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
          </ul>
        </div>
      </div>-->
      <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 map-footer space-01 wow fadeInLeft pull-right" data-wow-duration="1s" data-wow-delay="0.6s">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3693.3699775248583!2d70.804112!3d22.226037!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x1f91c732166bfec2!2sKavya+International!5e0!3m2!1sen!2sus!4v1491979669870" style="border:0; width:100%; height:518px; frameborder:0;<?php /*?>padding: 0px 0px 0px 66px;<?php */?>" allowfullscreen=""></iframe>
      </div>
      <div class="footer-inn">
        <div class=" col-lg-7 col-md-7 col-sm-6 col-xs-12 space-01">
          <div class="addresss wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.6s">
            <h2><b>KAVYA</b> INTERNATIONAL</h2>
            <h3>Dhwani Industrial Area, Street No. 2,<br>
              Nr Kotharia Solvent Railway Crossing, <br>
              Gondal High-Way, Kotharia,<br>
              Rajkot - 360 022, INDIA</h3>
            <p> <i class="fa fa-mobile fa-2x" aria-hidden="true"></i> : +91 9558025252 <b>(OFFICE)</b><br />
              <i class="fa fa-mobile fa-2x" aria-hidden="true"></i> : +91 98250 64601</p>
            <p class="mails"><b>E-mail</b>: <a href="mailto:info@kavyainternational.com" target="_blank">info@kavyainternational.com</a></p>
            <p class="mails"><b>Website</b>: <a href="http://www.kavyainternational.com" target="_blank">www.kavyainternational.com</a></p>
          </div>
          <div class="col-lg-12 col-md-12 main-licence">
          	<div class="col-md-6">
                <div class="licence wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.6s">
                    <img src="images/icon/ascb.png" alt="" />
                    <img src="images/icon/iso.png" alt="" />
                    <img src="images/icon/zqa.png" alt="" />
                </div>
            </div>
            <div class="col-md-6">
            	<p class="catlog"> <a href="http://www.kavyainternational.com/pdf/kavya-international-brochure.pdf" target="_blank"> Download Product Catalogue</a></p>
          	</div>
          </div>
          <div class="col-lg-12 col-md-12 space-01">
            <div class="social-footericon">
              <ul>
                <li><a href="https://www.facebook.com/Kavya-International-1924828084417455/" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                <li><a href="https://plus.google.com/111044066616882594658" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                <li><a href="https://www.instagram.com/kavya.international/" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                <li><a href="https://www.skype.com/en/" target="_blank"><i class="fa fa-skype" aria-hidden="true"></i></a></li>
                <li><a href="https://twitter.com/kavya_2017" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
              </ul>
            </div>
          </div>
          <?php /*?> <div class="col-lg- col-md-4 wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.6s">
                  	<div class="licence">
                    
                    </div>
          </div>
          <div class="col-lg- col-md-4 wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.6s">
                  	<div class="licence">
                    
                    </div>
          </div><?php */?>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="footer-copy2 wow flipIn" data-wow-duration="1s" data-wow-delay="1s">
  <div class="container">
    <div class="row wow flipInX">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="copyright2 wow fadeIn" data-wow-duration="2s" data-wow-delay="2s">
          <p>VISITOR NO.:&nbsp; <?php echo $cnt; ?></p>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="footer-copy wow flipIn" data-wow-duration="1s" data-wow-delay="1s">
  <div class="container">
    <div class="row wow flipInX">
      <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div class="copyright wow fadeIn" data-wow-duration="2s" data-wow-delay="2s">
          <p>&copy; Copyright 2017 Kavya International. All rights reserved.</p>
        </div>
      </div>
      <?php /*?><div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div class="work wow fadeIn" data-wow-duration="2s" data-wow-delay="2s">
          <p><i class="fa fa-code" aria-hidden="true"></i> Design &amp; Developed by <a href="http://www.globalerainfotech.com/" target="_blank" title="Concept Visualized by BHAVESH DHOLAKIA M: 9825072366">Global Era Infotech</a></p>
        </div>
      </div><?php */?>
    </div>
  </div>
</div>
<a id="scroll-top"><i class="fa fa-chevron-circle-up" aria-hidden="true"></i></a>
<script type="text/javascript" async="async" defer="defer" data-cfasync="false" src="https://mylivechat.com/chatinline.aspx?hccid=27257751"></script>
<?php
$count_file = 'visitor_count.txt';

if (!file_exists($count_file)) {
    file_put_contents($count_file, 0);
}

$cnt = (int)file_get_contents($count_file);
$cnt++;
file_put_contents($count_file, $cnt);
?>