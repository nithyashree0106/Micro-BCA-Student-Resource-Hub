<?php
session_start();

$conn = new mysqli("localhost", "root", "", "bca_hub");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Save data when form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['uName'];
    $email = $_POST['uEmail'];
    $phone = $_POST['uPhone'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);

    if ($stmt->execute()) {
        $_SESSION['name'] = $name;
        $message = "success";
    } else {
        $message = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>BCA Hub</title>
<style>
body { font-family: Arial; background:#f5f5f5; text-align:center; }
.card { background:white; padding:30px; margin:50px auto; width:300px; border-radius:10px; }
input { width:100%; padding:10px; margin:10px 0; }
button { padding:10px; width:100%; background:#4f46e5; color:white; border:none; }
.success { color:green; }
</style>
</head>

<body>

<div class="card">
<h2>Student Registration</h2>

<?php if($message == "success") echo "<p class='success'>Data Saved Successfully!</p>"; ?>

<form method="POST">
<input type="text" name="uName" placeholder="Enter Name" required>
<input type="email" name="uEmail" placeholder="Enter Email" required>
<input type="text" name="uPhone" placeholder="Enter Phone" required>

<button type="submit">Submit</button>
</form>

</div>

</body>
</html>