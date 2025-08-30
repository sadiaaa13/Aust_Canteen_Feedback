<?php
session_start();

$host = "localhost";
$user = "feedback";
$pass = "sadia13islam";
$db   = "feedback";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stid = trim($_POST["stid"]);

    if ($stid) {
        // Check if student exists
        $stmt = $conn->prepare("SELECT * FROM students WHERE stid=?");
        $stmt->bind_param("s", $stid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            // Auto-register student
            $insert = $conn->prepare("INSERT INTO students (stid) VALUES (?)");
            $insert->bind_param("s", $stid);
            $insert->execute();
            $insert->close();
        }

        $_SESSION["student"] = $stid;
        header("Location: index.php");
        exit;
    } else {
        $error = "⚠️ Please enter your Student ID.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      height: 100vh;
      background: linear-gradient(135deg, #c9fffdff, #99ceffff);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
      display: flex;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      overflow: hidden;
      max-width: 900px;
      width: 100%;
    }
    .login-left {
      flex: 1;
      background: linear-gradient(135deg, #7b2ff7, #f107a3);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      padding: 40px;
      flex-direction: column;
      text-align: center;
    }
    .login-left h1 {
      font-size: 2.5rem;
      font-weight: bold;
    }
    .login-left p {
      font-size: 1.1rem;
      margin-top: 15px;
    }
    .login-right {
      flex: 1;
      padding: 50px;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-login {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 10px;
      padding: 10px;
      transition: 0.3s;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
    }
    .small-text {
      font-size: 0.9rem;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <!-- Left Side -->
  <div class="login-left">
    <h1>Welcome Back!</h1>
    <p>Login with your Student ID to give feedback</p>
  </div>

  <!-- Right Side -->
  <div class="login-right">
    <h3 class="mb-4">Student Login</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Student ID</label>
        <input type="text" name="stid" class="form-control" placeholder="Enter your Student ID" required>
      </div>
      <button type="submit" class="btn btn-login w-100">Login</button>
    </form>

    <div class="small-text text-center mt-3">
      <a href="index.php">⬅ Back to Feedback</a>
    </div>
  </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
