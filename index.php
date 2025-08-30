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

$msg = "";

// Handle new feedback submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION["student"])) {
    $stid = $_SESSION["student"];
    $name = trim($_POST["name"]);
    $feedback = trim($_POST["feedback"]);

    if ($name && $feedback) {
        $stmt = $conn->prepare("INSERT INTO feedbacks (name, feedback, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("ss", $name, $feedback);
        $stmt->execute();
        $stmt->close();
        $msg = "✅ Thank you for your feedback!";
    } else {
        $msg = "⚠️ Please fill all fields.";
    }
}

// Load all feedbacks
$sql = "SELECT * FROM feedbacks ORDER BY time DESC";
$result = $conn->query($sql);

// Load student’s feedbacks if logged in
$student_feedbacks = [];
if (isset($_SESSION["student"])) {
    $stid = $_SESSION["student"];
    $sql2 = "SELECT * FROM feedbacks WHERE name='$stid' ORDER BY time DESC";
    $student_feedbacks = $conn->query($sql2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Canteen Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#ecf4ff;">



<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold">🍽️ Aust Canteen Feedback</a>
    <div>
      <?php if (isset($_SESSION["student"])): ?>
        <span class="text-light me-2">Logged in as: <?= $_SESSION["student"] ?></span>
        <a href="student_logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      <?php else: ?>
        <a href="student_login.php" class="btn btn-outline-light btn-sm">Student Login</a>
      <?php endif; ?>
      <a href="login.php" class="btn btn-warning btn-sm">Admin Login</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <!-- Feedback Form (only for logged-in students) -->
      <?php if (isset($_SESSION["student"])): ?>
      <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-body p-4">
          <h3 class="card-title text-center mb-4">Share Your Feedback</h3>

          <?php if ($msg): ?>
            <div class="alert alert-info text-center"><?= $msg ?></div>
          <?php endif; ?>

          <?php
          if (isset($_GET["msg"])) {
              if ($_GET["msg"] === "updated") {
                  echo '<div class="alert alert-success text-center">✅ Feedback updated successfully!</div>';
              } elseif ($_GET["msg"] === "notfound") {
                  echo '<div class="alert alert-danger text-center">❌ Feedback not found!</div>';
              }
          }
          ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Your Name</label>
              <input type="text" name="name" value="<?= $_SESSION["student"] ?>" class="form-control rounded-3" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Your Feedback</label>
              <textarea name="feedback" class="form-control rounded-3" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-3">Submit Feedback</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <!-- Student's Own Feedbacks -->
      <?php if (isset($_SESSION["student"])): ?>
        <h4 class="mb-3">My Feedback</h4>
        <?php if ($student_feedbacks->num_rows > 0): ?>
          <table class="table table-striped table-bordered shadow-sm">
            <thead class="table-dark">
              <tr>
                <th>Time</th>
                <th>Feedback</th>
                <th>Status</th>
                <th>Edit</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $student_feedbacks->fetch_assoc()): ?>
              <tr>
                <td><?= $row["time"] ?></td>
                <td><?= htmlspecialchars($row["feedback"]) ?></td>
                <td>
                  <?php if ($row["status"] === "fixed"): ?>
                    <span class="badge bg-success">Fixed</span>
                  <?php else: ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="edit.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-warning">Edit</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="alert alert-secondary">You haven’t submitted any feedback yet.</div>
        <?php endif; ?>
      <?php endif; ?>

      <!-- All Feedback (Public view) -->
      <h4 class="mt-5 mb-3">All Feedback</h4>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="card shadow-sm mb-3 border-0 rounded-4">
            <div class="card-body">
              <h5 class="card-title">
                <?= htmlspecialchars($row["name"]) ?>
                <?php if ($row["status"] === "fixed"): ?>
                  <span class="badge bg-success">Fixed</span>
                <?php endif; ?>
              </h5>
              <h6 class="card-subtitle mb-2 text-muted"><?= $row["time"] ?></h6>
              <p class="card-text"><?= nl2br(htmlspecialchars($row["feedback"])) ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="alert alert-secondary">No feedback yet. Be the first to submit!</div>
      <?php endif; ?>

    </div>
  </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
