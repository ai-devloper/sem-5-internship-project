<?php
session_start();
include 'db_config.php';

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    if($name != "" && $description != "" && $category != ""){
        $sql = "INSERT INTO ai_tools (name, description, category) VALUES ('$name', '$description', '$category')";
        if(mysqli_query($conn, $sql)){
            $msg = "<div class='alert alert-success'>✅ Tool Added Successfully!</div>";
        } else {
            $msg = "<div class='alert alert-danger'>❌ Error: ".mysqli_error($conn)."</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning'>⚠️ Please fill all fields.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add New Tool</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#0e1015; color:#fff;">
<div class="container mt-5" style="max-width:600px;">
  <h3>➕ Add New AI Tool</h3>
  <?php echo $msg; ?>
  <form method="POST">
    <div class="mb-3">
      <label>Tool Name</label>
      <input type="text" class="form-control" name="name" required>
    </div>
    <div class="mb-3">
      <label>Description</label>
      <textarea class="form-control" name="description" required></textarea>
    </div>
    <div class="mb-3">
      <label>Category</label>
      <select class="form-select" name="category" required>
        <option value="">Select Category</option>
        <option value="Text Generator">Text Generator</option>
        <option value="Image Generator">Image Generator</option>
        <option value="Code Generator">Code Generator</option>
        <option value="Video Generator">Video Generator</option>
        <option value="Email Generator">Email Generator</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Add Tool</button>
  </form>
</div>
</body>
</html>
