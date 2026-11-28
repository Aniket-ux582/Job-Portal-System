<?php

session_start();
include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seeker") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Count uploaded resumes
$resume_stmt = $conn->prepare(
    "SELECT COUNT(*) AS total FROM resumes WHERE user_id = ?"
);

$resume_stmt->bind_param("i", $user_id);
$resume_stmt->execute();

$resume_result = $resume_stmt->get_result();
$resume_count = $resume_result->fetch_assoc()["total"];

$resume_stmt->close();


// Count applications
$application_stmt = $conn->prepare(
    "SELECT COUNT(*) AS total FROM applications WHERE user_id = ?"
);

$application_stmt->bind_param("i", $user_id);
$application_stmt->execute();

$application_result = $application_stmt->get_result();
$application_count = $application_result->fetch_assoc()["total"];

$application_stmt->close();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Job Seeker Dashboard</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body>


<!-- Navigation -->

<div class="nav">

    <a href="../index.php">Home</a>

    <a href="../jobs.php">Jobs</a>

    <a href="dashboard.php">Dashboard</a>

    <a href="my-applications.php">My Applications</a>

    <a href="../logout.php">Logout</a>

</div>


<!-- Dashboard -->

<div class="container">

    <h2>Job Seeker Dashboard</h2>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
    </p>


    <hr>


    <div class="section">

        <h3>My Statistics</h3>

        <p>
            <strong>Resumes Uploaded:</strong>
            <?php echo $resume_count; ?>
        </p>

        <p>
            <strong>Jobs Applied:</strong>
            <?php echo $application_count; ?>
        </p>

    </div>


    <div class="section">

        <h3>Job Seeker Options</h3>

        <a
            class="button"
            href="../jobs.php"
        >
            Search Jobs
        </a>


        <a
            class="button"
            href="upload-resume.php"
        >
            Upload Resume
        </a>


        <a
            class="button"
            href="my-applications.php"
        >
            My Applications
        </a>

    </div>

</div>


</body>

</html>