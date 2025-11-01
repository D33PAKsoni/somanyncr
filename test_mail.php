<?php 
session_start();
date_default_timezone_set('asia/kolkata');
@extract($_POST);
@extract($_GET);
@extract($_SESSION);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('GUSER', 'noreply@somanyitmncr.com'); // GMail username
define('GPWD', 'nA=AOe)upglp'); // GMail password
require("PHPMailer/class.phpmailer.php");

function smtpmailer($to, $from, $from_name, $subject, $body) { 

	global $error;
	$mail = new PHPMailer();  // create a new object
	$mail->IsSMTP(); // enable SMTP
	$mail->IsHTML(true); // enable SMTP
	$mail->SMTPDebug = 1;  // debugging: 1 = errors and messages, 2 = messages only
         
$mail->SMTPSecure = "ssl";
	$mail->SMTPAuth = true;  // authentication enabled
	$mail->Host = 'somanyitmncr.com';
	$mail->Port = '465';
	$mail->Username = "noreply@somanyitmncr.com";  
	$mail->Password = "nA=AOe)upglp";           
	$mail->SetFrom($from, $from_name);
	$mail->Subject = $subject;
	$mail->Body = $body;
	$mail->AddAddress($to);

	if(!$mail->Send()) {
		$error = 'Mail error: '.$mail->ErrorInfo; 
		return false;
	} else {
		$error = 'Message sent!';
		return true;
	}
}

  













$msg='Hi This is Test Mail';






//$ADMIN_EMAIL=$clientEmail;

$recipient = "alimrewa@gmail.com";
$recipient1 = "alimrewa@gmail.com";

$email_subject = "Enwury From College Study";

smtpmailer($recipient, 'noreply@somanyitmncr.com', "noreply@somanyitmncr.com", "$email_subject", "$msg");




    
?>
thx