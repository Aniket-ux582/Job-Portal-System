<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "employer") {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: manage-jobs.php");
    exit();
}

$job_id = $_GET["id"];
$employer_id = $_SESSION["user_id"];

// Delete only the employer's own job
$stmt = $conn->prepare(
    "DELETE FROM jobs WHERE id = ? AND employer_id = ?"
);

$stmt->bind_param("ii", $job_id, $employer_id);

$stmt->execute();

$stmt->close();

header("Location: manage-jobs.php");
exit();

?>