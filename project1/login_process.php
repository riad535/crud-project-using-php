<?php

session_start();
include 'backend.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($username) || empty($password))
{
    $_SESSION['error'] = 'Please fill in all field';
    header("Location: login.php");
    exit;
}

$sql = "select * from users where username='$username' limit 1";

$result = $conn->query($sql);

if($result && $result->num_rows === 1)
{
    $user = $result->fetch_assoc();
    if(password_verify($password,$user['password']))
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname'];
        unset($_SESSION['error']);
        header("Location: home.php");
        exit;
    }
    else {
       $_SESSION['error'] = "Invalid password";
       header("Location: login.php");
       exit();
    }
}
else {
    $_SESSION['error'] = "UserName not Found";
    header("Location: login.php");
    exit();
}

$conn->close();
?>