<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$fullname = $_POST['fullname'] ?? '';
$age = $_POST['age'] ?? '';
$city = $_POST['city'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($fullname) || empty($age) || empty($city) || empty($username) || empty($email)) {
    die("All fields except password are required.");
}

if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET 
                fullname='$fullname',
                age='$age',
                city='$city',
                username='$username',
                email='$email',
                password='$hashed'
            WHERE id='$user_id'";
} else {
    $sql = "UPDATE users SET 
                fullname='$fullname',
                age='$age',
                city='$city',
                username='$username',
                email='$email'
            WHERE id='$user_id'";
}

if ($conn->query($sql)) {
    $_SESSION['fullname'] = $fullname; 
    $_SESSION['username'] = $username;
    echo "Profile updated successfully. <a href='home.php'>Go Home</a>";
} else {
    echo "Error updating profile: " . $conn->error;
}

$conn->close();
?>

?>