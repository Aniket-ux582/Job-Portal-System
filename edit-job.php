<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employer") {
    header("Location: ../login.php");
    exit();
}

$employer_id = $_SESSION["user_id"];

if (!isset($_GET["id"])) {
    header("Location: manage-jobs.php");
    exit();
}

$job_id = (int)$_GET["id"];

$message = "";


// Get job details

$stmt = $conn->prepare(
    "SELECT * FROM jobs
     WHERE id = ? AND employer_id = ?"
);

$stmt->bind_param("ii", $job_id, $employer_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Job not found.");
}

$job = $result->fetch_assoc();

$stmt->close();


// Update job

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $company = trim($_POST["company"]);
    $location = trim($_POST["location"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $salary = trim($_POST["salary"]);

    $update = $conn->prepare(
        "UPDATE jobs
         SET title = ?,
             company = ?,
             location = ?,
             category = ?,
             description = ?,
             salary = ?
         WHERE id = ? AND employer_id = ?"
    );

    $update->bind_param(
        "ssssssii",
        $title,
        $company,
        $location,
        $category,
        $description,
        $salary,
        $job_id,
        $employer_id
    );

    if ($update->execute()) {

        $message = "Job updated successfully!";

        // Get updated data

        $stmt = $conn->prepare(
            "SELECT * FROM jobs
             WHERE id = ? AND employer_id = ?"
        );

        $stmt->bind_param("ii", $job_id, $employer_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $job = $result->fetch_assoc();

        $stmt->close();

    } else {

        $message = "Failed to update job.";

    }

    $update->close();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Job</title>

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


<div class="form-container">

    <h2>Edit Job</h2>

    <?php if ($message != "") { ?>

        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <form method="POST">

        <label>Job Title:</label>

        <input
            type="text"
            name="title"
            value="<?php echo htmlspecialchars($job["title"]); ?>"
            required
        >


        <label>Company:</label>

        <input
            type="text"
            name="company"
            value="<?php echo htmlspecialchars($job["company"]); ?>"
            required
        >


        <label>Location:</label>

        <input
            type="text"
            name="location"
            value="<?php echo htmlspecialchars($job["location"]); ?>"
            required
        >


        <label>Category:</label>

        <input
            type="text"
            name="category"
            value="<?php echo htmlspecialchars($job["category"]); ?>"
            required
        >


        <label>Salary:</label>

        <input
            type="text"
            name="salary"
            value="<?php echo htmlspecialchars($job["salary"]); ?>"
            placeholder="Example: ₹30,000 - ₹40,000"
        >


        <label>Description:</label>

        <textarea
            name="description"
            rows="7"
            required
        ><?php echo htmlspecialchars($job["description"]); ?></textarea>


        <button type="submit">
            Update Job
        </button>

    </form>


    <br>

    <a href="manage-jobs.php">
        Back to Manage Jobs
    </a>

</div>

</body>

</html>