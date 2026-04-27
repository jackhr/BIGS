<?php

$errors = '';
if(trim($_POST['name'])!='') $name = $_POST['name'];
else $errors .= 'No Name';
if(trim($_POST['email'])!='') $email = $_POST['email'];
else $errors .= ' No Email';
$phone = $_POST['phone'];
if(trim($_POST['from'])!='') $from = $_POST['from'];
else $errors .= ' No Pickup';
if(trim($_POST['to'])!='') $to = $_POST['to'];
else $errors .= ' No Dropoff';
if(trim($_POST['date'])!='') {
    $date = DateTime::createFromFormat('m/d/Y', $_POST['date']);
    $date = date_format($date,'l j F, Y');
} else $errors .= ' No Date';
if(trim($_POST['time'])!='') $time = $_POST['time'];
else $errors .= ' No Time';
if(trim($_POST['passengers'])!='') $passengers = $_POST['passengers'];
else $errors .= ' No Passengers';
$details = trim($_POST['details']);

if($errors=='') {
$message = "
{$name} has sent a request for a VIP Escort. Details below:

{$passengers} Passengers
From: {$from}
To: {$to}
On: {$date}
At: {$time}
Email: {$email}
Phone: {$phone}
Details: {$details}
";

$mail = mail("info@bigscarrental.com,jrainey@tropicalstudios.com","VIP Escort Request - BigsCarRental.Com",$message,"From: info@bigscarrental.com");
if($mail===FALSE) {
    echo 'Mail Error';
} else {
    echo 'Success';
}
}
else {
    echo $errors;
}



?>
