<?php
$host = "localhost";
$user = "feedback";
$pass = "sadia13islam";
$db   = "feedback";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET["id"]);
$result = $conn->query("SELECT * FROM feedbacks WHERE id=$id");

if ($result->num_rows === 0) {
    header("Location: index.php?msg=notfound");
    exit;
}

$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $feedback = trim($_POST["feedback"]);

    if ($name && $feedback) {
        $stmt = $conn->prepare("UPDATE feedbacks SET name=?, feedback=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $feedback, $id);
        $stmt->execute();
        $stmt->close();

        // Redirect back with success message
        header("Location: index.php?msg=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
          <h3 class="card-title text-center mb-4">Edit Feedback</h3>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Your Name</label>
              <input type="text" name="name" class="form-control rounded-3"
                     value="<?= htmlspecialchars($row["name"]) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Your Feedback</label>
              <textarea name="feedback" class="form-control rounded-3" rows="4" required><?= htmlspecialchars($row["feedback"]) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-3">Update Feedback</button>
          </form>

          <div class="mt-3 text-center">
            <a href="index.php" class="text-decoration-none">⬅ Back to Feedback</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
