<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employer") {
    header("Location: ../login.php");
    exit();
}

$employer_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT
        applications.id AS application_id,
        applications.applied_at,
        jobs.title AS job_title,
        users.name AS applicant_name,
        users.email AS applicant_email,
        resumes.file_name

     FROM applications

     INNER JOIN jobs
        ON applications.job_id = jobs.id

     INNER JOIN users
        ON applications.user_id = users.id

     LEFT JOIN resumes
        ON applications.resume_id = resumes.id

     WHERE jobs.employer_id = ?

     ORDER BY applications.applied_at DESC"
);

$stmt->bind_param("i", $employer_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Job Applications</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body>

<div class="nav">

    <a href="../index.php">Home</a>
    <a href="../jobs.php">Jobs</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage-jobs.php">My Jobs</a>
    <a href="applications.php">Applications</a>
    <a href="../logout.php">Logout</a>

</div>


<div class="application-container">

    <h2>Job Applications</h2>

    <p>
        View applications received for your posted jobs.
    </p>


    <?php if ($result->num_rows > 0) { ?>

        <?php while ($application = $result->fetch_assoc()) { ?>

            <div class="application-card">

                <h3>
                    <?php echo htmlspecialchars($application["job_title"]); ?>
                </h3>

                <p>
                    <strong>Applicant Name:</strong>
                    <?php echo htmlspecialchars($application["applicant_name"]); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($application["applicant_email"]); ?>
                </p>

                <p>
                    <strong>Applied On:</strong>
                    <?php echo htmlspecialchars($application["applied_at"]); ?>
                </p>

                <p>
                    <strong>Resume:</strong>
                </p>


                <?php if (!empty($application["file_name"])) { ?>

                    <a
                        class="resume-button"
                        href="../uploads/resumes/<?php echo urlencode($application["file_name"]); ?>"
                        target="_blank"
                    >
                        View / Download Resume
                    </a>

                <?php } else { ?>

                    <p>
                        No resume available.
                    </p>

                <?php } ?>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="application-card">

            <h3>No Applications Yet</h3>

            <p>
                No applications have been received for your jobs yet.
            </p>

        </div>

    <?php } ?>


    <br>

    <a class="button" href="dashboard.php">
        Back to Employer Dashboard
    </a>

</div>

</body>

</html>