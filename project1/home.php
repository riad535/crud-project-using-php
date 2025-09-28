<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Extra styling just for home page info card */
    .info-card {
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 20px;
      margin-top: 20px;
      line-height: 1.8;
    }
    .info-card strong {
      display: inline-block;
      width: 90px;
      color: #333;
    }
    .logout-btn {
      display: block;
      text-align: center;
      margin-top: 20px;
      background: #ff4b5c;
      padding: 10px;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
    }
    .logout-btn:hover {
      background: #e03e4d;
    }
    .update-btn {
      display: block;
      text-align: center;
      margin-top: 20px;
      background: #20a426 ;
      padding: 10px;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
    }
    .update-btn:hover {
      background: #1f5c21;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?> 🎉</h2>
    <p style="text-align:center;">Your information is:</p>

    <div class="info-card">
      <?php
        $id = $_SESSION['user_id'];
        $sql = "SELECT * FROM users WHERE id = '$id'";
        $query = $conn->query($sql);
        $result = $query->fetch_assoc();

        echo "<p><strong>ID:</strong> " . htmlspecialchars($result['id']) . "</p>";
        echo "<p><strong>Name:</strong> " . htmlspecialchars($result['fullname']) . "</p>";
        echo "<p><strong>Age:</strong> " . htmlspecialchars($result['age']) . "</p>";
        echo "<p><strong>City:</strong> " . htmlspecialchars($result['city']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($result['email']) . "</p>";
      ?>
    </div>

    <a class="logout-btn" href="logout.php">Logout</a>
    <a class="update-btn" href="update.php">Update Profile</a>
  </div>

</body>
</html>
