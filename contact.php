<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
$form_randomizer = rand(11111,99999).rand(111,999).rand(1,9);
$_SESSION["fmr_kavya"] = $form_randomizer;
$form_key = base64_encode(rand(11111111,99999999)."/feedback/".$_SESSION["fmr_kavya"]."/".rand(111111,999999));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome To Kavya International</title>
<?php include("includes/css-on.php"); ?>
<!-- Event snippet for New URL conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-842611320/28R5CJrxzIcBEPj05JED'});
</script>
</head>
<body>
<?php include("includes/header-on.php"); ?>
<div id="contact">
  <div class="container" >
    <div class="row">
      <div class=" col-lg-4 col-md-4">
        <div class="breadcrumb">
          <ul>
            <li><a href="#">Contact Us</a> </li>
          </ul>
        </div>
      </div>
      <div class=" col-lg-6 col-md-6"> </div>
      <div class=" col-lg-2 col-md-2">
        <div class="page-icon"> <img src="images/icon/page/contact.png" alt="" title=""/> </div>
      </div>
    </div>
  </div>
</div>
<div class="contact-main wow fadeIn">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-md-4 wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
        <div class="contact-happy wow fadeIn" style="margin-top:80px" data-wow-duration="1s" data-wow-delay="0.7s">
          <h2 class="contact-happy-1"> <img src="images/happytohelp.jpg" alt="" class="img-responsive"/> </h2>
        </div>
      </div>
      <div class="col-lg-8 col-md-8 right-form wow fadeInRight" data-wow-duration="1s" data-wow-delay="1s">
        <?php
if($_SESSION["enqirysend_Error"] != "")
{

?>
        <div class="alert alert-danger">
          <h4 class="alert-heading">Error!</h4>
          <?php echo $_SESSION["enqirysend_Error"]; ?></div>
        <?php

$_SESSION["enqirysend_Error"] = "";

}

if($_SESSION["enqiry_Success"] != "")

{

?>
        <div class="alert alert-success">
          <h4 class="alert-heading">Success!</h4>
          <?php echo $_SESSION["enqiry_Success"]; ?></div>
        <?php

$_SESSION["enqiry_Success"] = "";

}

?>
        <form method="post" id="contact-form" class="wow fadeInLeft" data-wow-duration="0.4s" data-wow-delay="0.4s" action="contact-save.php" name="frm1" onSubmit="return validation()">
          <input type="hidden" name="formkey" value="<?php echo $form_key; ?>" />
          <input type="hidden" name="fmrkey" value="<?php echo $form_randomizer; ?>" />
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" class="form-control" value="" name="fname_<?php echo $form_randomizer;?>" id="fname_<?php echo $form_randomizer;?>" placeholder="Your Name" >
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" class="form-control" value="" name="email_<?php echo $form_randomizer;?>" id="email_<?php echo $form_randomizer;?>" placeholder="Your Email">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <input type="text" class="form-control" value="" name="phone_<?php echo $form_randomizer;?>" id="phone_<?php echo $form_randomizer;?>"   placeholder="Phone">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <input type="text" class="form-control" value="" id="company_<?php echo $form_randomizer;?>" name="company_<?php echo $form_randomizer;?>" placeholder="Your Company name">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <textarea class="form-control" value="" rows="3" id="message_<?php echo $form_randomizer;?>" name="message_<?php echo $form_randomizer;?>" placeholder="Your Message"></textarea>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <input type="text" class="form-cap" name="vcode_<?php echo $form_randomizer;?>" id="vcode_<?php echo $form_randomizer;?>"  placeholder="Verification Code" value="">
                <img src="random.php" class="imgcap" alt="Verification Code"> </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <button type="submit" name="submit" class="btn"><img src="images/send.png"  alt="" /></button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include("includes/footer.php"); ?>
<?php include("includes/js-on.php"); ?>
<script>
function validation()
	{
		 mErr = "";
		 setfocusField="";
		 var fmr = <?php echo $form_randomizer;?>;
		 
		 e=eval("document.frm1.fname_" +fmr);
		 if(e.value == null || e.value == "")
		 {
			mErr += "Enter Your Name\n";
			if(setfocusField=="")  setfocusField=e.name;
		 }
		 
		 e=eval("document.frm1.email_" +fmr);
		 if(e.value == null || e.value == "" || e.value == "E-mail:")
		 {
			mErr += "Enter E-mail\n";
			if(setfocusField=="")  setfocusField=e.name;
		 }
		 else
		 {
			if(checkEmail(e.value)==false)
			{
				mErr += "Enter Valid Email Address\n";
				 if(setfocusField=="")  setfocusField=e.name;
			}
		 }
		 
		 e=eval("document.frm1.phone_" +fmr);
		 if(e.value == null || e.value == "")
		 {
			mErr += "Enter Your Phone Number\n";
			if(setfocusField=="")  setfocusField=e.name;
		 }
		 
		 e=eval("document.frm1.company_" +fmr);
		 if(e.value == null || e.value == "")
		 {
			mErr += "Enter Your Company Name\n";
			if(setfocusField=="")  setfocusField=e.name;
		 }
		 e=eval("document.frm1.message_" +fmr);
		 if(e.value == null || e.value == "")
		 {
			mErr += "Enter  your Message\n";
			if(setfocusField=="")  setfocusField=e.name;
		 }
		 e=eval("document.frm1.vcode_" +fmr);
		 if(e.value == null || e.value == "")
		 {
			mErr += "Enter Verification Code\n";
			if(setfocusField=="")  setfocusField=e.name;
		 }

		if (mErr=="")
		{
				return true;
		}
		else
		{
		  alert ("Please enter following:\n\n" + mErr);
		  errorbox = eval('document.frm1.' +setfocusField);
		  errorbox.focus();  
		  return false;
		}
	}
	
function checkEmail(inputvalue){	
	var pattern=/^([a-zA-Z0-9_.-])+@([a-zA-Z0-9_.-])+\.([a-zA-Z])+([a-zA-Z])+/;
	if(pattern.test(inputvalue)){         
		return true;
	}else{   
		return false;
	}
}
 
 
function validphone()
{
	var phone1=document.frm1.phone.value;
	var s = "()[]-0123456789";
	for(var i=0; i<=phone1.length; i++)
	{
		if (phone1.substring(0,1) == ("-"))
		{
			alert("No '-' at the first Position...")
			document.frm1.phone.focus();
			document.frm1.phone.select();
			return false;
			break;
		}
		if (s.indexOf(phone1.charAt(i)) < 0)
		{
			alert("Please enter numeric values...")
			document.frm1.phone.focus();
			document.frm1.phone.select();
			return false;
			break;
		}
	}
}
</script>

<!-- WhatsApp Button -->
<a href="https://wa.me/919558025252" class="whatsapp-button" target="_blank">
    <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp" width="50" height="50">
</a>
</body>
</html>
