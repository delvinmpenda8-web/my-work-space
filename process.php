<?php
session_start();

#create a session arrayif it doesn't exist
if (!isset($_SESSION['students'])) {
	$_SESSION['students']=[];
}

// capture and sanitize form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$module = isset($_POST['module']) ? trim($_POST['module']) : '';
$result = isset($_POST['result']) ? (int)$_POST['result'] : 0;

// Result logic (pass/fail)
$status = ($result >= 50) ? "pass" : "fail";

// Store student in session array
$_SESSION['students'][] = [
	"name" => $name,
	"email" => $email,
	"module" => $module,
	"result" => $result,
	"status" => $status,
];

#Redirect to display page
header("Location:students.php");
exit();