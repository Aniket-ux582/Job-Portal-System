<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}

$sql = "
    SELECT
        jobs.id,
        jobs.title,
        jobs.company,
        jobs.location,
        jobs.category,
        jobs.salary,
        jobs.created_at,
        users.name AS employer_name
    FROM jobs
    INNER JOIN users
        ON jobs.employer_id = users.id
    ORDER BY jobs.created_at DESC
";

$result = $conn->query($sql);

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
    <a href="users.php">Users</a>
    <a href="jobs.php">Manage Jobs</a>
    <a href="../logout.php">Logout</a>

</div>


<div class="manage-container">

    <h2>Manage Jobs</h2>

    <p>
        View and manage all job postings in the portal.
    </p>


    <?php if ($result->num_rows > 0) { ?>

        <table class="admin-table">

            <tr>

                <th>ID</th>
                <th>Job Title</th>
                <th>Company</th>
                <th>Employer</th>
                <th>Location</th>
                <th>Category</th>
                <th>Salary</th>
                <th>Posted On</th>
                <th>Action</th>

            </tr>


            <?php while ($job = $result->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo $job["id"]; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($job["title"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($job["company"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($job["employer_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($job["location"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($job["category"]); ?>
                    </td>

                    <td>

                        <?php

                        if (!empty($job["salary"])) {
                            echo htmlspecialchars($job["salary"]);
                        } else {
                            echo "Not specified";
                        }

                        ?>

                    </td>

                    <td>
                        <?php echo htmlspecialchars($job["created_at"]); ?>
                    </td>

                    <td>

                        <a
                            href="delete-job.php?id=<?php echo $job["id"]; ?>"
                            onclick="return confirm('Are you sure you want to delete this job?');"
                        >
                            Delete
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <div class="manage-job">

            <h3>No Jobs Available</h3>

            <p>
                There are no job postings in the portal yet.
            </p>

        </div>

    <?php } ?>


    <br>

    <a class="button" href="dashboard.php">
        Back to Admin Dashboard
    </a>

</div>

</body>

</html>