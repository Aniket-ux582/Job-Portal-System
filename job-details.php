<?php

include "config/database.php";

if (!isset($_GET["id"])) {
    die("Job not found.");
}

$job_id = (int)$_GET["id"];

$stmt = $conn->prepare(
    "SELECT * FROM jobs WHERE id = ?"
);

$stmt->bind_param("i", $job_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Job not found.");
}

$job = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

    <title>
        <?php echo htmlspecialchars($job["title"]); ?> - Job Details
    </title>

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


<!-- Job Details -->

<div class="jobs-container">

    <div class="job-card">

        <h2>
            <?php echo htmlspecialchars($job["title"]); ?>
        </h2>


        <p>
            <strong>Company:</strong>
            <?php echo htmlspecialchars($job["company"]); ?>
        </p>


        <p>
            <strong>Location:</strong>
            <?php echo htmlspecialchars($job["location"]); ?>
        </p>


        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($job["category"]); ?>
        </p>


        <p>
            <strong>Salary:</strong>

            <?php

            if (!empty($job["salary"])) {
                echo htmlspecialchars($job["salary"]);
            } else {
                echo "Not specified";
            }

            ?>

        </p>


        <hr>


        <h3>Job Description</h3>

        <p>
            <?php echo nl2br(htmlspecialchars($job["description"])); ?>
        </p>


        <br>


        <a
            class="button"
            href="apply.php?id=<?php echo $job["id"]; ?>"
        >
            Apply for this Job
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