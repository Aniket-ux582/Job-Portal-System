<?php

session_start();

include "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, name, password, role
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"] = $user["role"];


            if ($user["role"] == "seeker") {

                header("Location: seeker/dashboard.php");
                exit();

            } elseif ($user["role"] == "employer") {

                header("Location: employer/dashboard.php");
                exit();

            } elseif ($user["role"] == "admin") {

                header("Location: admin/dashboard.php");
                exit();

            }

        } else {

            $message = "Invalid password!";

        }

    } else {

        $message = "Email not registered!";

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Job Portal - Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="nav">

    <a href="index.php">Home</a>
    <a href="jobs.php">Jobs</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>

</div>


<div class="form-container">

    <h2>Job Portal Login</h2>


    <?php if ($message != "") { ?>

        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <form method="POST">

        <label>Email:</label>

        <input
            type="email"
            name="email"
            required
        >


        <label>Password:</label>

        <input
            type="password"
            name="password"
            required
        >


        <button type="submit">
            Login
        </button>

    </form>


    <br>

    <p>
        Don't have an account?
        <a href="register.php">
            Register
        </a>
    </p>

</div>

</body>

</html>