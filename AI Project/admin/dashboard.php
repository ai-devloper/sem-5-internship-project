<?php
session_start();
include 'db_config.php';

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

$totalTools = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM ai_tools"));
$newTools = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM ai_tools WHERE DATE(created_at) >= CURDATE() - INTERVAL 7 DAY"));
$totalUsers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#0e1015; color:#fff;">
<div class="container mt-5">
  <h2>👨‍💻 Admin Dashboard</h2>
  <p><a href="add_tool.php" class="btn btn-success">Add New Tool</a> <a href="manage_tools.php" class="btn btn-warning">Manage Tools</a> <a href="logout.php" class="btn btn-danger">Logout</a></p>
  
  <div class="row">
    <div class="col-md-4"><div class="p-3 bg-dark rounded">Total Tools: <strong><?php echo $totalTools; ?></strong></div></div>
    <div class="col-md-4"><div class="p-3 bg-dark rounded">New Tools This Week: <strong><?php echo $newTools; ?></strong></div></div>
    <div class="col-md-4"><div class="p-3 bg-dark rounded">Registered Users: <strong><?php echo $totalUsers; ?></strong></div></div>
  </div>
</div>
</body>
</html>
