<?php
// admin_requests.php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Handle approve / reject actions
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["request_id"], $_POST["action"])) {
    $requestId = (int) $_POST["request_id"];
    $action = $_POST["action"] === "approve" ? "Approved" : "Rejected";

    $sql = "UPDATE sasp_requests SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $action, $requestId);
    $stmt->execute();
    $stmt->close();
}

// Fetch all requests (you can later paginate/filter)
$sql = "SELECT id, student_id, form_type, status, created_at, message
        FROM sasp_requests
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SASP Admin • Requests</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">SASP Admin</a>
    <div class="d-flex ms-auto">
      <span class="navbar-text me-3">
        <?= htmlspecialchars($_SESSION["admin_username"]) ?>
      </span>
      <a class="btn btn-sm btn-outline-light" href="admin_logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid my-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 mb-3">
      <div class="list-group">
        <a href="admin_dashboard.php" class="list-group-item list-group-item-action">
          Overview
        </a>
        <a href="admin_requests.php" class="list-group-item list-group-item-action active">
          Requests
        </a>
        <a href="#" class="list-group-item list-group-item-action">
          Students (coming)
        </a>
        <a href="#" class="list-group-item list-group-item-action">
          Units (coming)
        </a>
        <a href="#" class="list-group-item list-group-item-action">
          Announcements (coming)
        </a>
      </div>
    </div>

    <!-- Main -->
    <div class="col-md-9 col-lg-10">
      <h1 class="h4 mb-3">Student Requests</h1>

      <div class="table-responsive">
        <table class="table table-striped table-sm align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Student ID</th>
              <th>Form Type</th>
              <th>Status</th>
              <th>Submitted</th>
              <th>Message</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= (int)$row["id"] ?></td>
                <td><?= htmlspecialchars($row["student_id"]) ?></td>
                <td><?= htmlspecialchars($row["form_type"]) ?></td>
                <td>
                  <span class="badge 
                    <?php 
                    if ($row["status"] === "Approved") echo 'bg-success';
                    elseif ($row["status"] === "Rejected") echo 'bg-danger';
                    else echo 'bg-secondary';
                    ?>">
                    <?= htmlspecialchars($row["status"]) ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($row["created_at"]) ?></td>
                <td style="max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                  <?= htmlspecialchars($row["message"]) ?>
                </td>
                <td>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="request_id" value="<?= (int)$row["id"] ?>">
                    <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                  </form>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="request_id" value="<?= (int)$row["id"] ?>">
                    <button name="action" value="reject" class="btn btn-sm btn-outline-danger">Reject</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted">No requests found.</td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

</body>
</html>
