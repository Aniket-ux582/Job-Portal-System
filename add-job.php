<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employer") {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $employer_id = $_SESSION["user_id"];

    $title = trim($_POST["title"]);
    $company = trim($_POST["company"]);
    $location = trim($_POST["location"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $salary = trim($_POST["salary"]);

    $stmt = $conn->prepare(
        "INSERT INTO jobs
        (employer_id, title, company, location, category, description, salary)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "issssss",
        $employer_id,
        $title,
        $company,
        $location,
        $category,
        $description,
        $salary
    );

    if ($stmt->execute()) {

        $message = "Job posted successfully!";

    } else {

        $message = "Failed to post job.";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html>

<head>

    <link rel="stylesheet" href="../style.css">

</head>

<body>

    <nav class="navbar">
        <div class="nav-container">
            <h2>Job Portal</h2>

            <div>
                <a href="dashboard.php">Dashboard</a>
                <a href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <h2>Post a New Job</h2>

    <?php if ($message != "") { ?>

        <p><?php echo $message; ?></p>

    <?php } ?>

    <div class="form-container">

    <form method="POST">

        <label>Job Title:</label><br>

        <input
            type="text"
            name="title"
            required
        >

        <br><br>

        <label>Company Name:</label><br>

        <input
            type="text"
            name="company"
            required
        >

        <br><br>

        <label>Location:</label><br>

        <input
            type="text"
            name="location"
            placeholder="Kolkata"
            required
        >

        <br><br>

        <label>Category:</label><br>

        <input
            type="text"
            name="category"
            placeholder="IT / Marketing / Finance"
            required
        >

        <br><br>

        <label>Salary:</label><br>

        <input
            type="text"
            name="salary"
            placeholder="₹20,000 - ₹30,000"
        >

        <br><br>

        <label>Job Description:</label><br>

        <textarea
            name="description"
            rows="6"
            cols="40"
            required
        ></textarea>

        <br><br>

        <button type="submit">
            Post Job
        </button>

    </form>
    </div>
    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</body>

</html>