<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$sql = "select * from users where id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Profile</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Update Your Information</h2>

    <form action="update_process.php" method="POST">
      <input type="text" name="fullname" placeholder="Full Name" value="<?php echo $user['fullname']; ?>" required>
      <input type="number" name="age" placeholder="Age" value="<?php echo $user['age']; ?>" required>
      <input type="text" name="city" placeholder="City" value="<?php echo $user['city']; ?>" required>
      <input type="text" name="username" placeholder="Username" value="<?php echo $user['username']; ?>" required>
      <input type="email" name="email" placeholder="Email" value="<?php echo $user['email']; ?>" required>
      
      <input type="password" name="password" placeholder="New Password (leave blank if same)">
      
      <button type="submit">Update</button>
    </form>

    <p><a href="home.php">Back to Home</a></p>
  </div>
</body>
</html>