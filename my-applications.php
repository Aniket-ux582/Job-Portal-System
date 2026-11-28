<?php

session_start();
include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seeker") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT 
        applications.id,
        applications.applied_at,
        jobs.title,
        jobs.company,
        jobs.location,
        jobs.category,
        jobs.salary
     FROM applications
     INNER JOIN jobs ON applications.job_id = jobs.id
     WHERE applications.user_id = ?
     ORDER BY applications.applied_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Applications</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body>


<!-- Navigation -->

<div class="nav">

    <a href="../index.php">Home</a>

    <a href="../jobs.php">Jobs</a>

    <a href="dashboard.php">Dashboard</a>

    <a href="../logout.php">Logout</a>

</div>


<!-- Applications -->

<div class="application-container">

    <h2>My Applications</h2>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
    </p>


    <?php if ($result->num_rows > 0) { ?>


        <?php while ($application = $result->fetch_assoc()) { ?>

            <div class="application-card">

                <h3>
                    <?php echo htmlspecialchars($application["title"]); ?>
                </h3>


                <p>
                    <strong>Company:</strong>
                    <?php echo htmlspecialchars($application["company"]); ?>
                </p>


                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($application["location"]); ?>
                </p>


                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($application["category"]); ?>
                </p>


                <p>
                    <strong>Salary:</strong>

                    <?php

                    if (!empty($application["salary"])) {
                        echo htmlspecialchars($application["salary"]);
                    } else {
                        echo "Not specified";
                    }

                    ?>

                </p>


                <p>
                    <strong>Applied On:</strong>
                    <?php echo htmlspecialchars($application["applied_at"]); ?>
                </p>


                <p>
                    <strong>Status:</strong>
                    Application Submitted
                </p>

            </div>

        <?php } ?>


    <?php } else { ?>

        <div class="application-card">

            <h3>No Applications Yet</h3>

            <p>
                You have not applied for any jobs yet.
            </p>

            <a
                class="button"
                href="../jobs.php"
            >
                Search Jobs
            </a>

        </div>

    <?php } ?>


    <br>

    <a
        class="button"
        href="dashboard.php"
    >
        Back to Dashboard
    </a>

</div>


</body>

</html>