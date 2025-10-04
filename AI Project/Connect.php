<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "harsh_ai_project";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO user_information (Name, Email, Subject, Message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
          <meta charset='UTF-8'>
          <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body style='background:#0d1117;'>
        <script>
          Swal.fire({
            title: '🎉 Message Sent!',
            text: 'Thank you, $name! We’ll contact you soon.',
            icon: 'success',
            background: '#1a1a1a',
            color: '#fff',
            confirmButtonColor: '#00ffff',
            confirmButtonText: 'Cool 😎'
          }).then(() => {
            window.location.href = 'contact.php';
          });
        </script>
        </body>
        </html>
        ";
    } else {
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
          <meta charset='UTF-8'>
          <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body style='background:#0d1117;'>
        <script>
          Swal.fire({
            title: '⚠️ Error Occurred!',
            text: 'Something went wrong. Please try again later.',
            icon: 'error',
            background: '#1a1a1a',
            color: '#fff',
            confirmButtonColor: '#ff4444',
            confirmButtonText: 'Retry 🔁'
          }).then(() => {
            window.location.href = 'contact.php';
          });
        </script>
        </body>
        </html>
        ";
    }
}

$conn->close();
?>
