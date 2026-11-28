<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employer") {
    header("Location: ../login.php");
    exit();
}

$employer_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT * FROM jobs WHERE employer_id = ? ORDER BY created_at DESC"
);

$stmt->bind_param("i", $employer_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Jobs</title>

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

<div class="manage-container">

    <h2>Manage My Jobs</h2>

    <p>
        Here you can view, edit and delete your posted jobs.
    </p>

    <a class="button" href="add-job.php">
        Post New Job
    </a>

    <br><br>

    <?php if ($result->num_rows > 0) { ?>

        <?php while ($job = $result->fetch_assoc()) { ?>

            <div class="manage-job">

                <h3>
                    <?php echo htmlspecialchars($job["title"]); ?>
                </h3>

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

                <p>
                    <strong>Description:</strong>
                </p>

                <p>
                    <?php echo nl2br(htmlspecialchars($job["description"])); ?>
                </p>

                <br>

                <a
                    class="edit-button"
                    href="edit-job.php?id=<?php echo $job["id"]; ?>"
                >
                    Edit
                </a>

                <a
                    class="delete-button"
                    href="delete-job.php?id=<?php echo $job["id"]; ?>"
                    onclick="return confirm('Are you sure you want to delete this job?');"
                >
                    Delete
                </a>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="manage-job">

            <h3>No Jobs Posted</h3>

            <p>
                You have not posted any jobs yet.
            </p>

            <a class="button" href="add-job.php">
                Post Your First Job
            </a>

        </div>

    <?php } ?>

    <br>

    <a class="button" href="dashboard.php">
        Back to Dashboard
    </a>

</div>

</body>

</html>