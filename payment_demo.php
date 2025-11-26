<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $amount = floatval($_POST["amount"] ?? 0);

    if ($email === "" || $amount <= 0) {
        die("Invalid email or amount. <a href='payment_demo.php'>Back</a>");
    }

    // Simulate PayPal success
    $status = "COMPLETED";
    $fake_txn = "DEMO-" . uniqid();

    $stmt = $conn->prepare(
        "INSERT INTO payments (student_email, amount, payment_status, paypal_txn_id)
         VALUES (?,?,?,?)"
    );
    $stmt->bind_param("sdss", $email, $amount, $status, $fake_txn);
    $stmt->execute();
    $stmt->close();

    $message = "Payment recorded. Transaction ID: " . $fake_txn;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SASP • Payment Demo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container my-5">
  <div class="card card-soft">
    <div class="card-body">
      <h1 class="h5 mb-3">Payment Demo (PayPal-style)</h1>
      <?php if (!empty($message)): ?>
        <div class="alert alert-success mb-3"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Student Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Amount (AUD)</label>
          <input type="number" name="amount" step="0.01" min="1" class="form-control" value="50.00" required>
        </div>
        <button class="btn btn-primary">Pay with PayPal (Demo)</button>
      </form>
      <p class="small text-muted mt-2">
        In a real system this button would redirect to PayPal sandbox and return a
        real transaction ID. For Portfolio 10, we simulate and log the payment.
      </p>
    </div>
  </div>
</div>
</body>
</html>
