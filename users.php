<?php

session_start();

include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query(
    "SELECT id, name, email, role, created_at
     FROM users
     ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Users</title>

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

    <h2>Manage Users</h2>

    <p>
        View all registered users in the job portal.
    </p>


    <?php if ($result->num_rows > 0) { ?>

        <table class="admin-table">

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered On</th>

            </tr>


            <?php while ($user = $result->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo $user["id"]; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($user["name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($user["email"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($user["role"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($user["created_at"]); ?>
                    </td>

                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <div class="manage-job">

            <h3>No Users Found</h3>

            <p>
                There are no registered users yet.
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