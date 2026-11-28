<?php

session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seeker") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    die("Job not found.");
}

$job_id = (int)$_GET["id"];
$user_id = $_SESSION["user_id"];

$message = "";
$message_type = "";


// Check if job exists

$stmt = $conn->prepare(
    "SELECT id, title, company FROM jobs WHERE id = ?"
);

$stmt->bind_param("i", $job_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Job not found.");
}

$job = $result->fetch_assoc();

$stmt->close();


// Check if user already applied

$check = $conn->prepare(
    "SELECT id FROM applications
     WHERE job_id = ? AND user_id = ?"
);

$check->bind_param("ii", $job_id, $user_id);

$check->execute();

$check_result = $check->get_result();

if ($check_result->num_rows > 0) {

    $message = "You have already applied for this job.";
    $message_type = "warning";

} else {

    // Get latest resume

    $resume_stmt = $conn->prepare(
        "SELECT id, file_name
         FROM resumes
         WHERE user_id = ?
         ORDER BY uploaded_at DESC
         LIMIT 1"
    );

    $resume_stmt->bind_param("i", $user_id);

    $resume_stmt->execute();

    $resume_result = $resume_stmt->get_result();


    if ($resume_result->num_rows == 0) {

        $message = "Please upload your resume first.";
        $message_type = "warning";

    } else {

        $resume = $resume_result->fetch_assoc();

        $resume_id = $resume["id"];


        // Submit application

        $apply = $conn->prepare(
            "INSERT INTO applications
             (job_id, user_id, resume_id)
             VALUES (?, ?, ?)"
        );

        $apply->bind_param(
            "iii",
            $job_id,
            $user_id,
            $resume_id
        );


        if ($apply->execute()) {

            $message = "Application submitted successfully!";
            $message_type = "success";

        } else {

            $message = "Failed to submit application.";
            $message_type = "error";

        }

        $apply->close();
    }

    $resume_stmt->close();
}

$check->close();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Apply for Job</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>


<!-- Navigation -->

<div class="nav">

    <a href="index.php">Home</a>

    <a href="jobs.php">Jobs</a>

    <a href="login.php">Login</a>

    <a href="register.php">Register</a>

</div>


<!-- Application -->

<div class="jobs-container">

    <div class="job-card">

        <h2>Apply for Job</h2>


        <h3>
            <?php echo htmlspecialchars($job["title"]); ?>
        </h3>


        <p>
            <strong>Company:</strong>
            <?php echo htmlspecialchars($job["company"]); ?>
        </p>


        <hr>


        <p class="<?php echo $message_type; ?>">

            <?php echo htmlspecialchars($message); ?>

        </p>


        <?php if ($message == "Please upload your resume first.") { ?>

            <br>

            <a
                class="button"
                href="seeker/upload-resume.php"
            >
                Upload Resume
            </a>

        <?php } ?>


        <?php if ($message == "Application submitted successfully!") { ?>

            <br>

            <a
                class="button"
                href="seeker/my-applications.php"
            >
                View My Applications
            </a>

        <?php } ?>


        <br><br>


        <a
            class="button"
            href="job-details.php?id=<?php echo $job_id; ?>"
        >
            Back to Job Details
        </a>


        <a
            class="button"
            href="jobs.php"
        >
            Back to Jobs
        </a>

    </div>

</div>


</body>

</html>