<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seeker") {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_FILES["resume"]) || $_FILES["resume"]["error"] != 0) {

        $message = "Please select a resume file.";

    } else {

        $file = $_FILES["resume"];

        $file_name = $file["name"];
        $file_tmp = $file["tmp_name"];
        $file_size = $file["size"];

        $extension = strtolower(
            pathinfo($file_name, PATHINFO_EXTENSION)
        );

        $allowed_extensions = ["pdf", "doc", "docx"];


        if (!in_array($extension, $allowed_extensions)) {

            $message = "Only PDF, DOC and DOCX files are allowed.";

        } elseif ($file_size > 5 * 1024 * 1024) {

            $message = "File size must be less than 5 MB.";

        } else {

            $new_file_name =
                $_SESSION["user_id"] . "_" . time() . "." . $extension;

            $upload_path =
                "../uploads/resumes/" . $new_file_name;


            if (move_uploaded_file($file_tmp, $upload_path)) {

                $user_id = $_SESSION["user_id"];

                $stmt = $conn->prepare(
                    "INSERT INTO resumes (user_id, file_name)
                     VALUES (?, ?)"
                );

                $stmt->bind_param(
                    "is",
                    $user_id,
                    $new_file_name
                );


                if ($stmt->execute()) {

                    $message = "Resume uploaded successfully!";

                } else {

                    $message = "Failed to save resume information.";

                }

                $stmt->close();

            } else {

                $message = "Failed to upload resume.";

            }
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Upload Resume</title>

    <link rel="stylesheet" href="../style.css">

</head>

<body>

<div class="nav">

    <a href="../index.php">Home</a>
    <a href="../jobs.php">Jobs</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="my-applications.php">My Applications</a>
    <a href="../logout.php">Logout</a>

</div>


<div class="form-container">

    <h2>Upload Resume</h2>

    <p>
        Upload your resume to apply for jobs.
    </p>


    <?php if ($message != "") { ?>

        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <form method="POST" enctype="multipart/form-data">

        <label>Select Resume:</label>

        <input
            type="file"
            name="resume"
            accept=".pdf,.doc,.docx"
            required
        >

        <p>
            Allowed formats: PDF, DOC, DOCX
            <br>
            Maximum size: 5 MB
        </p>


        <button type="submit">
            Upload Resume
        </button>

    </form>


    <br>

    <a href="dashboard.php">
        Back to Dashboard
    </a>

</div>

</body>

</html>