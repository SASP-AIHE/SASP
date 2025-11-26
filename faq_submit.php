<?php
require_once "db.php";

$email   = trim($_POST['email'] ?? "");
$subject = trim($_POST['subject'] ?? "");
$message = trim($_POST['message'] ?? "");
$auto = "";

if ($email === "" || $subject === "" || $message === "") {
    die("Please fill all fields. <a href='faq.html'>Back</a>");
}

/* Very simple auto-reply logic for demo */
if (stripos($message, "enrol") !== false) {
    $auto = "Thank you for contacting SASP. For enrolment queries, please submit your details via the Student Portal and our admin team will review.";
} elseif (stripos($message, "extension") !== false) {
    $auto = "For assessment extensions, please use the Assessment Extension form in the Forms Hub. Your request will be logged and reviewed.";
} else {
    $auto = "Thank you for your question. The SASP team will review your query and respond using your registered email.";
}

$sql = "INSERT INTO faq_requests (student_email, subject, message, auto_reply_text)
        VALUES (?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $email, $subject, $message, $auto);
$stmt->execute();
$stmt->close();

// You *could* send a real email using mail(), but not required for portfolio.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SASP • FAQ Submitted</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container my-5">
  <div class="card card-soft">
    <div class="card-body">
      <h1 class="h5 mb-2">Thank you for your question</h1>
      <p class="small mb-2">Auto-generated reply:</p>
      <div class="alert alert-success">
        <?= nl2br(htmlspecialchars($auto)) ?>
      </div>
      <a href="faq.html" class="btn btn-primary btn-sm">Ask another question</a>
    </div>
  </div>
</div>
</body>
</html>
