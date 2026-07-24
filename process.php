<?php
session_start();

#create a session arrayif it doesn't exist
if (!isset($_SESSION['students'])) {
	$_SESSION['students']=[];
}

#this captures our form data
$name = $_POST['name'];
$email = $_POST['email'];
$module = $_POST['module'];
$result = $_POST['result'];

#Result Logic(fail/pass)
$status = ($result >=50)? "pass" : "fail";

#Store student in session array
$_SESSION['students'][]=[
	"name" => $_POST['name'],
	"email" => $_POST['email'],
	"module" => $_POST['module'],
	"result" => $_POST['result'],
	"status" => $status,
];

#Redirect to display page
header("location:students.php");
exit();
?>

