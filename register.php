<?php
// register.php - handles registration submission and inserts into DB

require_once "db.php";

function clean($conn, $value) {
    return mysqli_real_escape_string($conn, trim($value ?? ""));
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = clean($conn, $_POST["studentId"] ?? "");
    $full_name  = clean($conn, $_POST["fullName"] ?? "");
    $email      = clean($conn, $_POST["email"] ?? "");
    $course     = clean($conn, $_POST["course"] ?? "");
    $semester   = clean($conn, $_POST["semester"] ?? "");
    $elective   = clean($conn, $_POST["elective"] ?? "");

    // -------- VALIDATION (Portfolio point 3) --------
    if ($student_id === "")  $errors[] = "Student ID is required.";
    if ($full_name === "")   $errors[] = "Full name is required.";
    if ($email === "")       $errors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Email format is not valid.";
    if ($course === "")      $errors[] = "Course is required.";
    if ($semester === "")    $errors[] = "Semester is required.";

    if (empty($errors)) {
        $sql = "INSERT INTO students
                (student_id, full_name, email, course, semester, elective_preference)
                VALUES (?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss",
            $student_id,
            $full_name,
            $email,
            $course,
            $semester,
            $elective
        );

        if ($stmt->execute()) {
            // SUCCESS: go to your nice SASP success page
            header("Location: submitted.html");
            exit;
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
        $stmt->close();
    }
} else {
    $errors[] = "Invalid request method.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SASP • Registration Error</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container my-5">
  <div class="card card-soft">
    <div class="card-body">
      <h1 class="h5 mb-3">Registration Issue</h1>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <strong>Please fix the following:</strong>
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <a href="registration.html" class="btn btn-primary btn-sm">Back to registration</a>
    </div>
  </div>
</div>
</body>
</html>
