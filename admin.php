<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "feedback";
$pass = "sadia13islam";
$db   = "feedback";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Success message
$msg = "";
if (isset($_GET["msg"])) {
    if ($_GET["msg"] === "deleted") $msg = "✅ Feedback deleted successfully!";
    if ($_GET["msg"] === "fixed") $msg = "✅ Feedback marked as fixed!";
}

$sql = "SELECT * FROM feedbacks ORDER BY time DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#ecf4ff;">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold">📋Aust Canteen Feedback Dashboard</a>
    <div>
      <a href="index.php" class="btn btn-outline-light btn-sm">⬅ Back to Feedback Page</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="mb-4">Manage Feedback</h3>

  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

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
          <a href="delete.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Delete this feedback?');">Delete</a>
          <?php if ($row["status"] === "pending"): ?>
            <a href="fixed.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-success"
               onclick="return confirm('Mark this feedback as fixed?');">Fixed</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-info">No feedback available.</div>
  <?php endif; ?>
</div>

</body>
</html>
<?php $conn->close(); ?>
