<?php
session_start();
include 'db_config.php';

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

// Delete Logic
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM ai_tools WHERE id=$id");
    header("Location: manage_tools.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM ai_tools ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Tools</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#0e1015; color:#fff;">
<div class="container mt-5">
  <h3>🛠️ Manage AI Tools</h3>
  <table class="table table-dark table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)){ ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td>
          <a href="manage_tools.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
