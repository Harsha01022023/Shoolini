<?php

$conn = new mysqli("localhost","root","","mswebsite");

if($conn->connect_error){
die("Connection failed");
}

$name=$_POST['name'];
$email=$_POST['email'];
$subject=$_POST['subject'];
$message=$_POST['message'];

/* Save to database */

$sql="INSERT INTO contact_messages(name,email,subject,message)
VALUES('$name','$email','$subject','$message')";

$conn->query($sql);

/* Email sending */

$to="yourmail@gmail.com";
$headers="From: $email";

mail($to,$subject,$message,$headers);

echo "<script>alert('Message Sent Successfully');window.location='contact.php';</script>";

?>