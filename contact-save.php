<?php

@ob_flush();

@ob_clean();

@ob_start();

@session_start();



$sitepath = "http://kavyainternational.com/";



function checkblank($temptext)

{

	$temptext=trim($temptext);

	$temptext=strip_tags($temptext);

	if($temptext == "")

	{

		return true;

	}

	return false;

}

function StringRepairFull($temptext)

{

	$temptext=trim($temptext);

	$temptext=strip_tags($temptext, '<p><a><b><br><i><sup><sub><em><strong><center><span>');

	$temptext=str_replace("'","&#39;",$temptext);

	$temptext=str_replace("\"","&#34;",$temptext);

	return $temptext;

}



$rname=base64_decode($_POST["formkey"]);

if($rname=="")

{

	print "<META http-equiv='refresh' content=0;URL=contact.php>";

	exit;

}

else

{

	if($_POST["fmrkey"] == "")

	{

		print "<META http-equiv='refresh' content=0;URL=contact.php>";

		exit;

	}

	

	if($_POST["fmrkey"] != $_SESSION["fmr_kavya"])

	{

		print "<META http-equiv='refresh' content=0;URL=contact.php>";

		exit;

	}



	$cartkey=preg_split("/\//",base64_decode($_POST["formkey"]));

	if($cartkey[1] == "feedback")

	{

		$itemid = preg_replace ('/[^\d]/', '',$cartkey[2]);

		if($itemid != $_SESSION["fmr_kavya"])

		{

			print "<META http-equiv='refresh' content=0;URL=contact.php>";

			exit;

		}

		

		if($_SESSION["pbwrand_reg_code"]!=$_POST["vcode_".$_SESSION["fmr_kavya"]])

		{

			$_SESSION["enqirysend_Error"]="Invalid Verification Code";

			print "<META http-equiv='refresh' content=0;URL=contact.php#msg>";

			exit;

		}

		$_SESSION["pbwrand_reg_code"]="";

		

		$temp_fields_check = "fname,email,phone,company,message";

		$field_checks=preg_split("/,/",$temp_fields_check);

		for($i=0;$i<count($field_checks);$i++)

		{

			if(checkblank($_POST[$field_checks[$i]."_".$_SESSION["fmr_kavya"]]) == true)

			{

				$_SESSION["enqirysend_Error"]="Please fill all fields";

				print "<META http-equiv='refresh' content=0;URL=contact.php#msg>";	

				exit;

			}

		}		

	

		$t_name=StringRepairFull($_POST["fname_".$_SESSION["fmr_kavya"]]);

		$t_email=StringRepairFull($_POST["email_".$_SESSION["fmr_kavya"]]);

		$t_phone=StringRepairFull($_POST["phone_".$_SESSION["fmr_kavya"]]);				

		$t_company=StringRepairFull($_POST["company_".$_SESSION["fmr_kavya"]]);

		$t_message=StringRepairFull($_POST["message_".$_SESSION["fmr_kavya"]]);

		

		

		$to_email = "sales@kavyainternational.com";		

		

		/*$body='<style>';

		$body.='.border-class {';

		$body.='border:1px solid #C5C5C5;';

		$body.='background-color:#ffffff;';

		$body.='}';

		$body.='.logo {';

		$body.='float:left;';

		$body.='font-size: 44px;';

		$body.='margin-top:15px;';

		$body.='background-color:#1D1D1D;';

		$body.='}';

		$body.='.slogan {';

		$body.='clear:both;';

		$body.='float:left;';

		$body.='color: #FF6D00;font-size: 24px;';

		$body.='margin-top:15px;';

		$body.='background-color:#1D1D1D;';

		$body.='}';

		$body.='.border-class2 {';

		$body.='background-color:#ffffff;';

		$body.='}';

		$body.='.address-class {';

		$body.='line-height:16px;';

		$body.='padding-top:5px;';

		$body.='padding-left:10px;';

		$body.='}';

		$body.='.address-class2 {';

		$body.='line-height:16px;';

		$body.='}';	

		$body.='.fontclass {';

		$body.='font-size:12px;';

		$body.='font-family:Verdana, Arial, Helvetica, sans-serif;';

		$body.='}';

		$body.='.fontclassboldbig {';

		$body.='font-size:11px;';

		$body.='font-family:Verdana, Arial, Helvetica, sans-serif;';

		$body.='padding-top:4px;';

		$body.='color:#999999;';

		$body.='}';

		$body.='.bordertopbot {';

		$body.='border-top:1px solid #C5C5C5;';

		$body.='}';

		$body.='.borderbot2 {';

		$body.='border-bottom:1px dotted #E6771B;';

		$body.='}';

		$body.='.borderbot3 {';

		$body.='border-bottom:1px solid #E6771B;';

		$body.='}';

		$body.='.font11 {';

		$body.='font-size:11px;';

		$body.='}';

		$body.='.orderno {';

		$body.='font-size:12px;';

		$body.='padding-left:10px;';

		$body.='}';

		$body.='.additional {';

		$body.='font-size:11px;';

		$body.='font-family:Verdana, Arial, Helvetica, sans-serif;';

		$body.='}';

		$body.='</style>';*/

		$body='<table width="100%" border="0" cellspacing="0" cellpadding="3" class="fontclass border-class" align="center" style="border:1px solid #C5C5C5;">';		

		$body.='<tr><td width="100%" height="45" align="left" valign="middle" style="border-bottom:1px dotted;">';

		$body.='<a href="'.$sitepath.'" target="_blank" style="text-decoration:none;color:#5f2611;font-size:18px;"><strong>&nbsp;Kavya International</strong></a></td>';

		$body.='</tr>';		

		$body.='<tr class="border-class2">';

		$body.='<td height="20" align="left" valign="top" class="bordertopbot"><table width="98%" border="0" cellspacing="0" cellpadding="2" class="fontclass" align="center">';

		$body .= '<tr>';

		$body .= '<td width="100%" align="left" colspan="2">&nbsp;</td>';

		$body .= '</tr>';

		$body .= '<tr>';

		

		$body .= '<td width="25%" align="left" valign="top"><b>Name :</b></td>';

		$body .= '<td width="75%" align="left" valign="top">' . $t_name. '</td>'  ;

		$body .= '</tr>';

		

		$body .= '<tr>';

		$body .= '<td width="25%" align="left" valign="top"><b>Email :</b></td>';

		$body .= '<td width="75%" align="left" valign="top">' . $t_email. '</td>'  ;

		$body .= '</tr>';

		

		$body .= '<tr>';

		$body .= '<td width="25%" align="left" valign="top"><b>Phone :</b></td>';

		$body .= '<td width="75%" align="left" valign="top">' . $t_phone. '</td>'  ;

		$body .= '</tr>';

		$body .= '<tr>';

		$body .= '<td width="25%" align="left" valign="top"><b>Company Name :</b></td>';

		$body .= '<td width="75%" align="left" valign="top">' . $t_company. '</td>'  ;

		$body .= '</tr>';

		$body .= '<tr>';

		$body .= '<td width="25%" align="left" valign="top"><b>Message :</b></td>';

		$body .= '<td width="75%" align="left" valign="top">' . $t_message. '</td>'  ;

		$body .= '</tr>';

		

		$body .= '<tr>';

		$body .= '<td width="100%" colspan="2" align="left">&nbsp;</td>';

		$body .= '</tr>';

		

		$body .= '<tr>';

		$body .= '<td width="100%" align="left" colspan="2"><b>Regards,</b></td>';

		$body .= '</tr>';

		

		$body .= '<tr>';

		$body .= '<td width="100%" align="left" colspan="2"><b>Kavya International</b></td>';

		$body .= '</tr>';

		

		$body .= '<tr>';

		$body .= '<td width="100%" align="left" colspan="2">&nbsp;</td>';

		$body .= '</tr></table></td></tr>';

		$body.='</table></td>';

		$body.='</tr>';

		$body=$body.'</table>';

		

		$subject = "Feedback from ".$t_email;

		$headers = "MIME-Version: 1.0\n";

		$headers .= "Content-type: text/html; charset=iso-8859-1\n";

		$headers .= "From: <do-not-reply@kavyainternational.com>\r\n";

		//$headers .= "Cc: <hiren@globalerainc.com>\r\n";

	//	@mail($to_email, $subject, $body, $headers);

		

		

		//$subject = "Feedback from ".$t_email;

//		$headers = "MIME-Version: 1.0\n";

//		$headers .= "Content-type: text/html; charset=UTF-8\n";

//		

//		$headers .= "From: <no-reply@mediacampaigner.com>\r\n";

//

//       $headers .= "Reply-To: no-reply@mediacampaigner.com" . "\r\n";

//		@mail($to_email, $subject, $body, $headers);

		

		$_SESSION["enqiry_Success"]="Feedback submitted successfully.";

		print "<META http-equiv='refresh' content=0;URL=contact.php#msg>";

		exit;

	}

	else

	{

		print "<META http-equiv='refresh' content=0;URL=index.php>";

		exit;

	}

}

?>

