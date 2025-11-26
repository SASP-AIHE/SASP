<?php
require_once "db.php";

$counts = [
  "students" => 0,
  "faq"      => 0,
  "payments" => 0,
  "paidSum"  => 0
];

$res = $conn->query("SELECT COUNT(*) AS c FROM students");
$counts["students"] = $res->fetch_assoc()["c"] ?? 0;

$res = $conn->query("SELECT COUNT(*) AS c FROM faq_requests");
$counts["faq"] = $res->fetch_assoc()["c"] ?? 0;

$res = $conn->query("SELECT COUNT(*) AS c, COALESCE(SUM(amount),0) AS s FROM payments WHERE payment_status='COMPLETED'");
$row = $res->fetch_assoc();
$counts["payments"] = $row["c"] ?? 0;
$counts["paidSum"]  = $row["s"] ?? 0.0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SASP • Portfolio 10 Report</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container my-5">
  <div class="card card-soft">
    <div class="card-body">
      <h1 class="h4 mb-3">SASP Portfolio 10 – Database Report</h1>
      <table class="table table-sm">
        <tbody>
          <tr>
            <th>Total registered students</th>
            <td><?= (int)$counts["students"] ?></td>
          </tr>
          <tr>
            <th>FAQ / contact questions logged</th>
            <td><?= (int)$counts["faq"] ?></td>
          </tr>
          <tr>
            <th>Completed payments</th>
            <td><?= (int)$counts["payments"] ?></td>
          </tr>
          <tr>
            <th>Total payments amount (AUD)</th>
            <td><?= number_format($counts["paidSum"], 2) ?></td>
          </tr>
        </tbody>
      </table>
      <p class="small text-muted mb-0">
        This page is used as the Portfolio 10 “report” view, demonstrating that
        the front-end SASP portal is now connected to a real database.
      </p>
    </div>
  </div>
</div>
</body>
</html>
