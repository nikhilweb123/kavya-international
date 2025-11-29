<?php

session_start();

error_reporting(E_ALL);

ini_set('display_errors', 0);

$form_randomizer = rand(11111,99999).rand(111,999).rand(1,9);

$_SESSION["fmr_ivtech"] = $form_randomizer;

$form_key = base64_encode(rand(11111111,99999999)."/feedback/".$_SESSION["fmr_ivtech"]."/".rand(111111,999999));

?>

<!DOCTYPE html>

<html>

<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>IVTEC</title>

<meta content="">

<meta description="">

<meta keywords="">

<!-- CSS -->

<?php require("includes/css_script.php"); ?>

</head>

<body>

<!--<div class=""></div>-->

<?php require("includes/header.php"); ?>

<div class="container-fluid banner-0px">

  <div class="parallax" id="contact"></div>

</div>

<div class="container-fluid">

  <div class="container">

    <div class="row">

      <div class="col-md-4">

        <div class="content-cont">

          <div class="contact">

            <li><span><img src="images/map.png" alt="" /></span>

              <div class="contact-info">&nbsp;IVTEC SYSTEM

                1st Floor, Sadguru Complex-1,

                Opp. Ambika Park, Raiya Road, 

                Rajkot - 360007 Gujarat, India</div>

            <li>

            <li><span><img src="images/mail.png" alt="" /></span>

              <div class="contact-info">&nbsp;info@ivtecsystems.com</div>

            <li>

            <li><span><img src="images/num.png" alt="" /></span>

              <div class="contact-info">&nbsp;+91 99131 46005</div>

            <li> 

          </div>

        </div>

      </div>

      <div class="col-md-8">

        <div class="demo-cont">

          <div class="img-sign-cont">

            <div class="col-md-12 polyg-cont">

              <div class="poly-cont">

                <div class="trapezoid-cont">

                  <iframe src="https://www.google.com/maps/d/embed?mid=1VNWm6EJDgBPpU2IbSAQs86MkTtQ" style=" width:100%; height:280px; overflow:hidden;border:0;" frameborder="0"  allowfullscreen></iframe>                </div>

              </div>

              <img src="images/shadow-cont.png" alt="" /> </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>

<div class="container">

  <div class="row">

    <div class="col-md-12">

      <div class="cont-head">

        <h3>Quick Contact</h3>

      </div>

    </div>

  </div>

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

  <form class="contact-form" id="contact-form" action="contact-save.php" method="post" name="cform" onSubmit="return validationContact();">

    <input type="hidden" name="formkey" value="<?php echo $form_key; ?>" />

    <input type="hidden" name="fmrkey" value="<?php echo $form_randomizer; ?>" />

    <div class="row">

      <div class="col-md-6">

        <div class="cont-frm">

          <input type="text" placeholder="Name" id="sname_<?php echo $form_randomizer;?>" name="sname_<?php echo $form_randomizer;?>">

          <input type="text" placeholder="Phone" id="phone_<?php echo $form_randomizer;?>" name="phone_<?php echo $form_randomizer;?>">

        </div>

      </div>

      <div class="col-md-6">

        <div class="cont-frm">

          <input type="text" placeholder="Company" id="company_<?php echo $form_randomizer;?>" name="company_<?php echo $form_randomizer;?>">

          <input type="text" placeholder="Email" id="email_<?php echo $form_randomizer;?>" name="email_<?php echo $form_randomizer;?>">

        </div>

      </div>

    </div>

    <textarea id="message_<?php echo $form_randomizer;?>" name="message_<?php echo $form_randomizer;?>" placeholder="Message" cols="30" rows="10"></textarea>

    

      <div class="row">

      <div class="col-md-6">

        <input type="text" id="vcode_<?php echo $form_randomizer;?>" name="vcode_<?php echo $form_randomizer;?>" placeholder="Verification Code *" />

      </div>

      <div class="col-md-6"> <img src="random.php" alt="" style="display:inline-block;">

        <button type="submit" class="button">Send</button>

      </div>

    </div>

      <!--<div class="row">

      <div class="col-md-4">

      <div class="g-recaptcha" data-sitekey="6LdmVS0UAAAAALnQNdxpi35r3zlJheLNYHsPIDSb"></div></div>

        <button type="submit" class="button">Send</button>   

   </div>-->

  </form>

</div>

<script type="text/javascript">

function validationContact()

{

	 mErr = "";

	 setfocusField="";

	 

	 var fmr = <?php echo $form_randomizer;?>;

	 

	 e=eval("document.cform.sname_" +fmr );

	 if(e.value == null || e.value == "")

	 {

		mErr += "Enter Name\n";

		if(setfocusField=="")  setfocusField=e.name;

	 }

	 

	 e=eval("document.cform.email_" +fmr );

	 if (validEmail(e.value) == false || validEmail(e.value) == null || validEmail(e.value) == "")

	 {

		mErr += "Enter Valid Email\n";

		if(setfocusField=="")  setfocusField=e.name;

	 }

	 

	 e=eval("document.cform.message_" +fmr );

	 if(e.value == null || e.value == "")

	 {

		mErr += "Enter Message\n";

		if(setfocusField=="")  setfocusField=e.name;

	 }

	 

	 e=eval("document.cform.vcode_" +fmr );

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

	   errorbox = eval('document.cform.' +setfocusField);

	   errorbox.focus();  

	   return false;

	 }

}



function validEmail(inputvalue){	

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

<?php require("includes/footer.php"); ?>

<?php require("includes/footer_script.php"); ?>

</body>

</html>

