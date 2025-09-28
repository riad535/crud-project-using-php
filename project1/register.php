<?php
session_start();
include 'backend.php';

$fullname = $_POST['fullname'] ?? '';
$age = $_POST['age'] ?? '';
$city = $_POST['city'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirmpassword = $_POST['comfirmpassword'] ?? '';

if(empty($fullname)||empty($age)||empty($city)||empty($username)||empty($email)||empty($password))
{
    die("All fields are required!!");
}

if($confirmpassword != $password)
{
    die("Password do not match");
}

$hashpassword = password_hash($password,PASSWORD_DEFAULT);
try{
    $obj = new Backend();
    $obj->insert('users', [
        'fullname' => $fullname,
        'age'      => $age,
        'city'     => $city,
        'username' => $username,
        'email'    => $email,
        'password' => $hashpassword
    ]);
    $_SESSION['success'] = "Registration successful. Please login.";
    header("Location: login.php");
    exit;
  } 
  catch (Exception $e) {
    echo $e->getMessage();
  }
  
?>