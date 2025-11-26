<?php
// admin_dashboard.php
session_start();
require_once "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Get some summary numbers
$counts = [
    "students" => 0,
    "requests_total" => 0,
    "requests_pending" => 0,
    "units" => 0,
];

$res = $conn->query("SELECT COUNT(*) AS c FROM students");
if ($row = $res->fetch_assoc()) $counts["students"] = (int)$row["c"];

$res = $conn->query("SELECT COUNT(*) AS c FROM sasp_requests");
if ($row = $res->fetch_assoc()) $counts["requests_total"] = (int)$row["c"];

$res = $conn->query("SELECT COUNT(*) AS c FROM sasp_requests WHERE status = 'Pending'");
if ($row = $res->fetch_assoc()) $counts["requests_pending"] = (int)$row["c"];

$res = $conn->query("SELECT COUNT(*) AS c FROM units");
if ($row = $res->fetch_assoc()) $counts["units"] = (int)$row["c"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SASP Admin Dashboard</title>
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
        <a href="admin_dashboard.php" class="list-group-item list-group-item-action active">
          Overview
        </a>
        <a href="admin_requests.php" class="list-group-item list-group-item-action">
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

    <!-- Main content -->
    <div class="col-md-9 col-lg-10">
      <h1 class="h4 mb-3">Overview</h1>

      <div class="row g-3">
        <div class="col-sm-6 col-lg-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6 class="text-muted text-uppercase small mb-1">Students</h6>
              <div class="h3 mb-0"><?= $counts["students"] ?></div>
              <p class="small text-muted mb-0">Registered in SASP</p>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6 class="text-muted text-uppercase small mb-1">Total Requests</h6>
              <div class="h3 mb-0"><?= $counts["requests_total"] ?></div>
              <p class="small text-muted mb-0">All form submissions</p>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6 class="text-muted text-uppercase small mb-1">Pending</h6>
              <div class="h3 mb-0"><?= $counts["requests_pending"] ?></div>
              <p class="small text-muted mb-0">Awaiting decision</p>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h6 class="text-muted text-uppercase small mb-1">Units</h6>
              <div class="h3 mb-0"><?= $counts["units"] ?></div>
              <p class="small text-muted mb-0">Configured in portal</p>
            </div>
          </div>
        </div>
      </div>

      <hr class="my-4">

      <h2 class="h5 mb-3">Next actions</h2>
      <ul class="small">
        <li>Review pending student requests in the <a href="admin_requests.php">Requests</a> section.</li>
        <li>Configure units and outlines (Phase 2 / 3).</li>
        <li>Publish announcements for students.</li>
      </ul>
    </div>
  </div>
</div>

</body>
</html>
