<?php 
session_start();

if($_SERVER['REQUEST_METHOD'] !== "POST"){
	die("METHOD NOT ALLOWED");
}

$errors = [];

// sanitization and validation 
$name = sanitize($_POST['name']);
$email = sanitize($_POST['email']);
$password = sanitize($_POST['password']);
$phone = sanitize($_POST['phone']);

// name validation 
if(empty($name))
{
	// $errors[] = "the name is required";
	array_push($errors,"the name field is required");
}elseif(strlen($name) < 3)
{
	array_push($errors,"the name field must be greater than 3");
}elseif(strlen($name) > 20)
{
	array_push($errors,"the name field must be less than 20");
}

// validation email

if(empty($email))
{
	array_push($errors,"the email field is required");
}elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
	array_push($errors,"the email IS INVALID");
}

// PASSWORD VALIDATION 

if(empty($password))
{
	array_push($errors,"the password field is required");
}elseif(strlen($password) < 6)
{
	array_push($errors,"the password field must be greater than 6");
}elseif(strlen($password) > 50)
{
	array_push($errors,"the password field must be less than 50");
}

// phone validation 
if(empty($phone))
{
	array_push($errors,"the phone field is required");
// 11 or 13
// 01063760442 +2001063760442
}elseif(strlen($phone) !== 11 && strlen($phone) !== 14)
{
	array_push($errors,"the phone field must be 11 number or 14 (in case strated with country key)");
}


if(!empty($errors))
{
	$_SESSION['errors'] = $errors;
	header("location:../index.php");
}


// success data 

$user = [
	"name" => $name,
	"email" => $email,
	"phone" => $phone,
];

$_SESSION['user'] = $user;
header("location:../profile.php");













function sanitize($input)
{
	return htmlspecialchars(trim($input));
}