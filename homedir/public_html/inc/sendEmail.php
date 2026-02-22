<?php

// Replace this with your own email address
$siteOwnersEmail = 'pureHeatBiz@gmail.com';

if($_POST) {
$con = mysqli_connect('localhost','id8323516_loveexcelsall','loveexcelsall123','id8323516_loveexcelsall');


   $name = trim(stripslashes($_POST['contactName']));
   $email = trim(stripslashes($_POST['contactEmail']));
   $subject = trim(stripslashes($_POST['contactSubject']));
   $contact_message = trim(stripslashes($_POST['contactMessage']));
   $checkbox = isset($_POST['optIn']) ? $_POST['optIn'] : "No dont sign me up for special offers!";

 
   // Check Name
	if (strlen($name) < 2) {
		$error['name'] = "Please enter your name.";
	}
	// Check Email
	if (!preg_match('/^[a-z0-9&\'\.\-_\+]+@[a-z0-9\-]+\.([a-z0-9\-]+\.)*+[a-z]{2}/is', $email)) {
		$error['email'] = "Please enter a valid email address.";
	}
	// Check Message
	if (strlen($contact_message) < 15) {
		$error['message'] = "Please enter your message. It should have at least 15 characters.";
	}
   // Subject

    $mailsubject = 'Contact Form Details';

   // Set Message
  $email_body = '<html><body>';
			$email_body .= '<strong><h1>#LoveExcelsAll</h1></strong>';
			$email_body .= '<table rules="all" style="border-color: #666;" cellpadding="10">';
			$email_body .= "<tr style='background: #eee;'><td><strong>Name:</strong> </td><td>" . strip_tags($_POST['contactName']) . "</td></tr>";
			$email_body .= "<tr><td><strong>Email:</strong> </td><td>" . strip_tags($_POST['contactEmail']) . "</td></tr>";
			$email_body .= "<tr><td><strong>Phone Number:</strong> </td><td>" . strip_tags($_POST['contactSubject']) . "</td></tr>";
			$email_body .= "<tr><td><strong>Message:</strong> </td><td>" . $_POST['contactMessage'] . "</td></tr>";
			$email_body .= "<tr><td><strong>IN FOR SPECIAL EVENTS, AND OFFERS? </strong> </td><td>" . $checkbox. "</td></tr>";
			$email_body .= "</table>";
			$email_body .= "</body></html>";
   // Set From: header
   $from =  $name . " <" . $email . ">";

   // Email Headers
	$headers = "From: " . $from . "\r\n";
	$headers .= "Reply-To: ". $email . "\r\n";
 	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

$headers = "From: " . $from . "\r\n"; // This is the email address the generated message will be from. We recommend using something like noreply@yourdomain.com.
	$headers .= "Reply-To: ". $email . "\r\n";
			$headers .= "MIME-Version: 1.0\r\n";
			$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
			$headers .= "X-Mailer: PHP/".phpversion();
   if (!@$error) {

      ini_set("sendmail_from", $siteOwnersEmail); // for windows server
      $mail = mail($siteOwnersEmail, $mailsubject, $email_body, $headers);
       
		if ($mail) { 
		 $q = mysqli_query($con,"INSERT INTO `contactdetails`(`name`, `email`, `phone`, `message`, `checkbox`) VALUES ('".$name."','".$email."','".$subject."','".$contact_message."','".$checkbox."')");
		echo "OK";
		 }
      else { echo "Something went wrong. Please try again."; }
		
	} # end if - no validation error

	else {

		$response = (isset($error['name'])) ? $error['name'] . "<br /> \n" : null;
		$response .= (isset($error['email'])) ? $error['email'] . "<br /> \n" : null;
		$response .= (isset($error['message'])) ? $error['message'] . "<br />" : null;
		
		echo $response;

	} # end if - there was a validation error

}

?>